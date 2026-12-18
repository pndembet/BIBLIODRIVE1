<?php if (!isset($_COOKIE['cookies_acceptes'])): ?>
<div class="alert alert-dark fixed-bottom m-3 shadow d-flex flex-wrap justify-content-between align-items-center" id="bandeauCookies" style="z-index: 1050;">
    <span class="me-3 small">
         Ce site utilise uniquement des cookies techniques nécessaires à votre session et à votre panier d'emprunt (conformité RGPD).
    </span>
    <button type="button" class="btn btn-primary btn-sm mt-2 mt-sm-0" onclick="accepterCookies()">
        J'accepte
    </button>
</div>
<script>
function accepterCookies() {
    document.cookie = "cookies_acceptes=1; max-age=" + (365 * 24 * 60 * 60) + "; path=/";
    document.getElementById('bandeauCookies').remove();
}
</script>
<?php endif; ?>
