<?php
/**
 * models/AssistantModel.php — assistant conversationnel SmartPark.
 *
 * Fonctionne toujours sans clé API grâce à une base de connaissances locale.
 * Si une clé est configurée dans config/ai.local.php, tente une API compatible
 * OpenAI puis retombe silencieusement sur la réponse locale en cas d'échec.
 * Aucune conversation n'est stockée et la clé n'est jamais exposée.
 */
class AssistantModel
{
    private static $config = null;
    private static $knowledge = null;

    /** Valeurs par défaut, identiques à config/ai.example.php. */
    private static function defaults()
    {
        return array(
            'enabled'    => false,
            'provider'   => 'openrouter',
            'api_key'    => '',
            'endpoint'   => 'https://openrouter.ai/api/v1/chat/completions',
            'model'      => 'meta-llama/llama-3.3-70b-instruct:free',
            'timeout'    => 12,
            'max_tokens' => 350,
            'site_url'   => 'http://localhost/smartpark',
        );
    }

    /** Configuration effective : ai.local.php prioritaire, sinon l'exemple. */
    public static function config()
    {
        if (self::$config !== null) {
            return self::$config;
        }

        $file = __DIR__ . '/../../config/ai.local.php';
        if (!is_file($file)) {
            $file = __DIR__ . '/../../config/ai.example.php';
        }

        $loaded = is_file($file) ? require $file : array();
        if (!is_array($loaded)) {
            $loaded = array();
        }

        $config = array_merge(self::defaults(), $loaded);

        /* Normalisation défensive des valeurs. */
        $config['enabled']    = !empty($config['enabled']);
        $config['provider']   = strtolower(trim((string) $config['provider']));
        $config['api_key']    = trim((string) $config['api_key']);
        $config['endpoint']   = trim((string) $config['endpoint']);
        $config['model']      = trim((string) $config['model']);
        $config['timeout']    = max(3, (int) $config['timeout']);
        $config['max_tokens'] = min(1200, max(80, (int) $config['max_tokens']));
        $config['site_url']   = trim((string) $config['site_url']);

        if ($config['endpoint'] === '') {
            $config['endpoint'] = 'https://openrouter.ai/api/v1/chat/completions';
        }
        if ($config['model'] === '') {
            $config['model'] = 'meta-llama/llama-3.3-70b-instruct:free';
        }

        self::$config = $config;
        return self::$config;
    }

    /** L'API distante est-elle utilisable ? */
    public static function available()
    {
        $config = self::config();
        return $config['enabled']
            && $config['api_key'] !== ''
            && function_exists('curl_init');
    }

    /** Réponse complète à un message utilisateur. */
    public static function reply($message)
    {
        $message = trim((string) $message);
        $intent  = self::detect($message);

        if (self::available()) {
            $apiReply = null;
            try {
                $apiReply = self::callApi($message);
            } catch (\Throwable $e) {
                $apiReply = null; // Repli local, aucune erreur brute révélée.
            }
            if (is_string($apiReply) && $apiReply !== '') {
                return array(
                    'reply'       => $apiReply,
                    'source'      => 'api',
                    'suggestions' => $intent['suggestions'],
                );
            }
        }

        return array(
            'reply'       => $intent['reply'],
            'source'      => 'local',
            'suggestions' => $intent['suggestions'],
        );
    }

    /** Consigne envoyée au modèle distant. */
    public static function systemPrompt()
    {
        return 'Tu es l’assistant virtuel de SmartPark, un service de parking à Tunis. '
            . 'SmartPark permet de rechercher un parking, réserver et payer une place, '
            . 'gérer un abonnement, enregistrer des véhicules, laisser des avis ou des '
            . 'réclamations, et utiliser un espace conducteur. Un back office est réservé '
            . 'aux administrateurs. Réponds toujours en français, de façon courte et utile '
            . '(2 à 4 phrases), sans inventer de données personnelles, de prix ou de '
            . 'disponibilités. Ne donne jamais de mot de passe, de clé ou de donnée bancaire. '
            . 'Pour un dossier personnel, oriente vers ?page=avis ou contact@smartpark.tn.';
    }

    /** Appel HTTP compatible OpenAI. Renvoie null en cas d'échec. */
    private static function callApi($message)
    {
        $config = self::config();

        $payload = array(
            'model'       => $config['model'],
            'messages'    => array(
                array('role' => 'system', 'content' => self::systemPrompt()),
                array('role' => 'user', 'content' => $message),
            ),
            'temperature' => 0.4,
            'max_tokens'  => $config['max_tokens'],
        );

        $headers = array(
            'Content-Type: application/json',
            'Accept: application/json',
            'Authorization: Bearer ' . $config['api_key'],
        );
        if ($config['site_url'] !== '') {
            $headers[] = 'HTTP-Referer: ' . $config['site_url'];
            $headers[] = 'X-Title: SmartPark';
        }

        $ch = curl_init($config['endpoint']);
        if ($ch === false) {
            return null;
        }

        curl_setopt_array($ch, array(
            CURLOPT_POST           => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_USERAGENT      => 'SmartParkAssistant/1.0',
            CURLOPT_HTTPHEADER     => $headers,
            CURLOPT_POSTFIELDS     => json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            CURLOPT_TIMEOUT        => $config['timeout'],
            CURLOPT_CONNECTTIMEOUT => min(5, $config['timeout']),
            CURLOPT_FOLLOWLOCATION => false,
        ));

        $raw    = @curl_exec($ch); // Aucune alerte brute dans la réponse JSON.
        $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if (!is_string($raw) || $status < 200 || $status >= 300) {
            return null;
        }

        $data = json_decode($raw, true);
        if (!is_array($data)
            || !isset($data['choices'][0]['message']['content'])
            || !is_string($data['choices'][0]['message']['content'])) {
            return null;
        }

        return self::cleanResponse($data['choices'][0]['message']['content']);
    }

    /** Nettoie le texte renvoyé par l'API (jamais de HTML, 1200 caractères max). */
    private static function cleanResponse($text)
    {
        $text = strip_tags((string) $text);
        $text = trim($text);
        if ($text === '') {
            return null;
        }

        $text = preg_replace('/[ \t]+/u', ' ', $text);
        $text = preg_replace('/\n{3,}/u', "\n\n", $text);
        $text = mb_substr($text, 0, 1200, 'UTF-8');

        $text = trim($text);
        return $text === '' ? null : $text;
    }

    /** Base de connaissances locale : intentions, mots-clés pondérés, réponses. */
    private static function knowledge()
    {
        if (self::$knowledge !== null) {
            return self::$knowledge;
        }

        self::$knowledge = array(
            'forgot_password' => array(
                'keywords' => array(
                    'mot de passe' => 8, 'oublie' => 6, 'oubli' => 6, 'password' => 6,
                    'reinitialis' => 5, 'reset' => 5, 'acces' => 2,
                ),
                'reply' => 'Ouvrez ?page=forgot-password et saisissez l’adresse e-mail de votre compte : la demande est enregistrée pour vérification. Un administrateur valide ensuite la réinitialisation depuis le back office, puis vous pourrez définir un nouveau mot de passe. Pour votre sécurité, l’assistant ne peut ni afficher ni transmettre un mot de passe.',
                'suggestions' => array('Comment créer un compte ?', 'Comment me connecter ?', 'Contacter le support'),
            ),
            'cancel' => array(
                'keywords' => array(
                    'annul' => 6, 'modif' => 6, 'changer' => 4, 'deplacer' => 4,
                    'supprimer' => 4, 'reserv' => 1,
                ),
                'reply' => 'Pour annuler ou modifier une réservation, ouvrez ?page=reservations et utilisez les actions disponibles sur la ligne concernée. Une réservation déjà payée ne peut pas être supprimée : signalez le problème via ?page=avis ou contactez l’accueil du parking. Vérifiez le statut et la date avant de confirmer.',
                'suggestions' => array('Comment réserver ?', 'Comment payer ?', 'Voir mes réservations'),
            ),
            'subscription' => array(
                'keywords' => array(
                    'abonn' => 6, 'mensuel' => 4, 'annuel' => 4, 'formule' => 3,
                    'illimite' => 3, 'mois' => 1,
                ),
                'reply' => 'Les abonnements SmartPark sont gérés depuis ?page=abonnement, avec des formules mensuelles ou annuelles et le stationnement illimité selon l’offre. Vous pouvez créer, consulter ou mettre à jour votre abonnement dans cet espace. Le paiement suit le même parcours sécurisé que pour une réservation.',
                'suggestions' => array('Quels sont les tarifs ?', 'Comment payer ?', 'Voir mon espace'),
            ),
            'payment' => array(
                'keywords' => array(
                    'payer' => 5, 'paiement' => 5, 'paiements' => 5, 'regler' => 4,
                    'carte' => 2, 'edinar' => 3, 'portefeuille' => 2, 'mobile' => 1,
                    'transaction' => 3,
                ),
                'reply' => 'Le paiement se fait depuis ?page=paiement après le choix du parking et du créneau. SmartPark accepte la carte bancaire, la carte e-DINAR et le portefeuille mobile, avec un récapitulatif du montant avant validation. Une référence de réservation s’affiche à la fin pour vos justificatifs.',
                'suggestions' => array('Comment réserver ?', 'Comment annuler ?', 'Voir mes réservations'),
            ),
            'reservation' => array(
                'keywords' => array(
                    'reserv' => 4, 'place' => 2, 'disponibilite' => 3, 'booking' => 3,
                    'choisir' => 1,
                ),
                'reply' => 'Pour réserver, ouvrez ?page=recherche, choisissez un parking puis une place et un créneau, et validez. Vous serez redirigé vers ?page=paiement pour régler la réservation. Retrouvez ensuite vos réservations dans ?page=reservations.',
                'suggestions' => array('Quels sont les tarifs ?', 'Comment payer ?', 'Comment annuler ?'),
            ),
            'search' => array(
                'keywords' => array(
                    'recherch' => 5, 'trouv' => 4, 'proche' => 4, 'pres' => 3,
                    'localis' => 4, 'parking' => 2, 'parkings' => 2, 'carte' => 2,
                    'disponibilite' => 2,
                ),
                'reply' => 'Ouvrez ?page=recherche pour explorer les parkings de Tunis, filtrer par disponibilité et voir la distance, le tarif et les options. Cliquez sur un parking pour afficher sa fiche, choisir une place et lancer la réservation. La carte interactive vous aide à comparer les parkings proches de votre destination.',
                'suggestions' => array('Comment réserver ?', 'Quels sont les tarifs ?', 'Quels sont les horaires ?'),
            ),
            'vehicles' => array(
                'keywords' => array(
                    'vehicul' => 5, 'voiture' => 4, 'immatricul' => 4, 'plaque' => 3,
                    'modele' => 2, 'marque' => 2, 'enregistrer' => 1,
                ),
                'reply' => 'Votre espace véhicules se trouve dans ?page=vehicules : vous pouvez y ajouter une voiture, renseigner sa plaque et son modèle, puis la modifier ou la supprimer. Un véhicule enregistré facilite la réservation et l’identification au parking. Vérifiez la plaque avant d’enregistrer pour éviter les erreurs.',
                'suggestions' => array('Comment réserver ?', 'Voir mon espace', 'Comment payer ?'),
            ),
            'review' => array(
                'keywords' => array(
                    'avis' => 4, 'reclamation' => 6, 'plainte' => 6, 'signal' => 5,
                    'probleme' => 2, 'note' => 2, 'commentaire' => 2, 'satisfaction' => 2,
                ),
                'reply' => 'Pour laisser un avis ou signaler un problème, ouvrez ?page=avis et décrivez la situation avec le parking concerné. Une réclamation non résolue ne peut pas être supprimée et reste suivie par l’équipe. Vous pouvez aussi écrire à contact@smartpark.tn pour un cas urgent.',
                'suggestions' => array('Contacter le support', 'Comment annuler ?', 'Quels sont les horaires ?'),
            ),
            'admin' => array(
                'keywords' => array(
                    'admin' => 6, 'administrateur' => 6, 'back office' => 7, 'backoffice' => 7,
                    'tableau de bord' => 6, 'gestion' => 3, 'utilisateurs' => 3, 'gerer' => 3,
                ),
                'reply' => 'Le back office est réservé au rôle Administrateur et s’ouvre via ?page=admin après connexion sur ?page=admin/login. Il permet de gérer les utilisateurs, parkings, réservations, services, abonnements, véhicules et réclamations. Si vous êtes conducteur ou agent, utilisez votre espace personnel accessible depuis ?page=user-space.',
                'suggestions' => array('Comment me connecter ?', 'Comment créer un compte ?', 'Voir mon espace'),
            ),
            'account' => array(
                'keywords' => array(
                    'compte' => 3, 'inscription' => 5, 'inscri' => 5, 'enregistr' => 3,
                    'connexion' => 4, 'connect' => 4, 'login' => 3, 'register' => 3,
                    'identifiant' => 3,
                ),
                'reply' => 'La connexion se fait sur ?page=login et la création de compte sur ?page=register. Après connexion, votre espace conducteur regroupe vos réservations, abonnements, véhicules et demandes. Si vous n’avez pas encore de compte, l’inscription est gratuite et prend moins d’une minute.',
                'suggestions' => array('J’ai oublié mon mot de passe', 'Comment réserver ?', 'Voir mon espace'),
            ),
            'pricing' => array(
                'keywords' => array(
                    'prix' => 4, 'tarif' => 4, 'tarifs' => 4, 'cout' => 4, 'coute' => 4,
                    'combien' => 2, 'cher' => 2, 'gratuit' => 2, 'dinar' => 2, 'dt' => 2,
                    'heure' => 1,
                ),
                'reply' => 'Les parkings SmartPark affichent un tarif de 1,0 à 2,5 DT par heure selon le parking et ses options (couvert, borne électrique). Le total est calculé selon la durée choisie, avec 0,5 DT de frais de service au paiement. Consultez les prix à jour en ouvrant ?page=recherche, puis cliquez sur un parking.',
                'suggestions' => array('Comment réserver ?', 'Comment payer ?', 'Quels sont les horaires ?'),
            ),
            'hours' => array(
                'keywords' => array(
                    'horaire' => 5, 'horaires' => 5, 'ouvert' => 3, 'ouverture' => 3,
                    'fermeture' => 3, 'contact' => 5, 'telephone' => 5, 'joindre' => 4,
                    'support' => 4, 'adresse' => 3, 'mail' => 3, 'email' => 2,
                ),
                'reply' => 'SmartPark est basé à Tunis et plusieurs parkings partenaires sont ouverts 24h/24 ; les horaires exacts sont indiqués sur chaque fiche parking dans ?page=recherche. Pour joindre l’équipe, écrivez à contact@smartpark.tn. Une demande urgente liée à une réservation peut aussi passer par ?page=avis.',
                'suggestions' => array('Trouver un parking', 'Laisser un avis', 'Comment réserver ?'),
            ),
            'chatbot' => array(
                'keywords' => array(
                    'chatbot' => 5, 'bot' => 4, 'assistant' => 4, 'intelligence artificielle' => 5,
                    'qui es tu' => 6, 'tu es qui' => 6, 'comment fonctionne' => 3, 'reponse' => 2,
                ),
                'reply' => 'Je suis l’assistant virtuel SmartPark : je réponds en français aux questions courantes sur la recherche de parking, la réservation, le paiement, les abonnements, les véhicules et les réclamations. Mes réponses sont automatiques et je ne demande jamais de mot de passe ni de données bancaires. Pour un dossier personnel précis, utilisez ?page=avis ou contact@smartpark.tn.',
                'suggestions' => array('Comment réserver ?', 'Quels sont les tarifs ?', 'J’ai oublié mon mot de passe'),
            ),
            'thanks' => array(
                'keywords' => array(
                    'merci' => 3, 'remerci' => 4, 'thanks' => 3, 'parfait' => 2,
                    'super' => 2, 'genial' => 2,
                ),
                'reply' => 'Avec plaisir ! Je reste disponible si vous avez une autre question sur les parkings, les réservations ou votre compte. Vous pouvez aussi explorer ?page=recherche pour trouver une place dès maintenant.',
                'suggestions' => array('Trouver un parking', 'Comment réserver ?', 'Voir mon espace'),
            ),
            'greeting' => array(
                'keywords' => array(
                    'bonjour' => 1, 'bonsoir' => 1, 'salut' => 1, 'hello' => 1,
                    'coucou' => 1, 'bonne journee' => 1, 'bonne soiree' => 1,
                ),
                'reply' => 'Bonjour et bienvenue sur SmartPark, votre assistant de parking à Tunis. Je peux vous aider à réserver une place, consulter les tarifs, gérer un abonnement ou retrouver votre compte. Posez-moi votre question ou choisissez une suggestion ci-dessous.',
                'suggestions' => array('Comment réserver une place ?', 'Quels sont les tarifs ?', 'J’ai oublié mon mot de passe'),
            ),
            'default' => array(
                'keywords' => array(),
                'reply' => 'Je peux vous aider sur les 7 services SmartPark : 1) recherche de parking, 2) réservation, 3) paiement, 4) abonnement, 5) véhicules, 6) avis et réclamations, 7) espace conducteur. Précisez votre besoin — par exemple « comment réserver ? » ou « quels sont les tarifs ? ». Pour l’administration, le back office est réservé aux comptes Admin.',
                'suggestions' => array('Comment réserver ?', 'Quels sont les horaires ?', 'Comment fonctionne l’abonnement ?'),
            ),
        );

        return self::$knowledge;
    }

    /** Détecte l'intention la mieux notée (repli sur l'aide générale). */
    private static function detect($message)
    {
        $normalized = self::normalize($message);
        $knowledge  = self::knowledge();
        $bestKey    = 'default';
        $bestScore  = 0;

        foreach ($knowledge as $key => $intent) {
            $score = 0;
            foreach ($intent['keywords'] as $keyword => $weight) {
                if (self::hasKeyword($normalized, $keyword)) {
                    $score += (int) $weight;
                }
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $bestKey   = $key;
            }
        }

        return array(
            'key'         => $bestKey,
            'score'       => $bestScore,
            'reply'       => $knowledge[$bestKey]['reply'],
            'suggestions' => $knowledge[$bestKey]['suggestions'],
        );
    }

    /** Recherche un mot-clé entier, ou son préfixe pour les radicaux longs. */
    private static function hasKeyword($normalized, $keyword)
    {
        $keyword = trim((string) $keyword);
        if ($keyword === '') {
            return false;
        }

        $padded = ' ' . $normalized . ' ';
        if (strpos($padded, ' ' . $keyword . ' ') !== false) {
            return true;
        }

        if (strlen($keyword) >= 5) {
            foreach (explode(' ', $normalized) as $word) {
                if ($word !== '' && strpos($word, $keyword) === 0) {
                    return true;
                }
            }
        }

        return false;
    }

    /** Minuscules + suppression des accents + ponctuation. */
    private static function normalize($text)
    {
        $text = mb_strtolower(trim((string) $text), 'UTF-8');
        $text = strtr($text, self::accents());
        $text = preg_replace('/[^a-z0-9]+/u', ' ', $text);
        $text = preg_replace('/\s+/u', ' ', (string) $text);
        return trim((string) $text);
    }

    /** Table de correspondance des caractères accentués. */
    private static function accents()
    {
        return array(
            'à' => 'a', 'â' => 'a', 'ä' => 'a', 'á' => 'a', 'ã' => 'a', 'å' => 'a',
            'ç' => 'c',
            'é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e',
            'î' => 'i', 'ï' => 'i', 'í' => 'i', 'ì' => 'i',
            'ô' => 'o', 'ö' => 'o', 'ó' => 'o', 'ò' => 'o', 'õ' => 'o',
            'ù' => 'u', 'û' => 'u', 'ü' => 'u', 'ú' => 'u',
            'ÿ' => 'y', 'ñ' => 'n', 'œ' => 'oe', 'æ' => 'ae',
        );
    }
}
