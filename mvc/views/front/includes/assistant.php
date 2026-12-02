<?php
/* Widget de l'assistant SmartPark — inclus dans le layout front. */
?>
<div class="sp-chat" id="sp-chat"
     data-endpoint="<?= e(url('assistant')) ?>"
     data-token="<?= e(csrf_token()) ?>">

  <button class="sp-chat-launch" type="button"
          aria-label="Ouvrir l’assistant SmartPark"
          aria-expanded="false" aria-controls="sp-chat-panel">
    <span class="sp-chat-launch-icon" aria-hidden="true">🤖</span>
    <span class="sp-chat-online"><span class="sp-chat-online-dot" aria-hidden="true"></span>En ligne</span>
  </button>

  <section class="sp-chat-panel" id="sp-chat-panel" role="dialog" aria-modal="false"
           aria-labelledby="sp-chat-title" aria-hidden="true" inert>
    <header class="sp-chat-head">
      <div class="sp-chat-avatar" aria-hidden="true">🤖</div>
      <div class="sp-chat-head-text">
        <h2 class="sp-chat-title" id="sp-chat-title">Assistant SmartPark</h2>
        <p class="sp-chat-status"><span class="sp-chat-status-dot" aria-hidden="true"></span>Réponses instantanées</p>
      </div>
      <button class="sp-chat-close" type="button" aria-label="Fermer l’assistant">×</button>
    </header>

    <div class="sp-chat-messages" id="sp-chat-messages" role="log"
         aria-live="polite" aria-relevant="additions">
      <article class="sp-chat-msg sp-chat-msg--bot">
        <div class="sp-chat-bubble">
          <p>Bonjour 👋 Je suis l’assistant SmartPark. Je peux vous aider à trouver un parking, réserver une place, comprendre les tarifs ou gérer votre compte.</p>
        </div>
      </article>
    </div>

    <div class="sp-chat-suggestions" id="sp-chat-suggestions" aria-label="Questions rapides">
      <button class="sp-chat-chip" type="button" data-question="Comment réserver une place ?">Comment réserver une place ?</button>
      <button class="sp-chat-chip" type="button" data-question="Quels sont les tarifs ?">Quels sont les tarifs ?</button>
      <button class="sp-chat-chip" type="button" data-question="J’ai oublié mon mot de passe">J’ai oublié mon mot de passe</button>
    </div>

    <form class="sp-chat-form" id="sp-chat-form">
      <label class="sp-chat-sr-only" for="sp-chat-input">Votre message</label>
      <textarea class="sp-chat-input" id="sp-chat-input" rows="1" maxlength="600"
                placeholder="Posez votre question…" autocomplete="off"></textarea>
      <button class="sp-chat-send" type="submit" aria-label="Envoyer le message">➤</button>
    </form>

    <p class="sp-chat-foot">Réponses automatiques — ne partagez pas de données sensibles.</p>
  </section>
</div>
