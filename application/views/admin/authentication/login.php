<?php
/**
 * Login Form (admin)
 */

// DO NOT REMOVE This is for automated testing to validate we see that page
echo viewHelper::getViewTestTag('login');

/* ============================================================
 * OQSF — AJOUTS : chemins images & styles
 * - On utilise une URL stable vers /upload/admintheme/oqsf_admin/images
 * - Évite les chemins relatifs fragiles (../../assets/...) et le cache assets
 * ============================================================ */
$imgBase = Yii::app()->baseUrl . '/upload/admintheme/oqsf_admin/images';
$logoUrl = $imgBase . '/logo-white.png';   // mets ici ton logo (fond transparent si possible)
$imgBase  = Yii::app()->baseUrl . '/upload/admintheme/oqsf_admin/images';
$heroUrl  = $imgBase . '/hero_background.png';   
?>

<!-- ============================================================
     OQSF — Styles épurés (UX/UI)
     - Bandeau brand (logo + titre)
     - Carte de login modernisée
     - Bouton aux couleurs OQSF
     - Fond neutre
     ============================================================ -->
<style>
/* ================================
   OQSF — Design du FORMULAIRE ADMIN
   - Carte clean, header subtil
   - Champs plus hauts, focus visible
   - Bouton pleine largeur
   - Petits détails UX (espaces, hover, etc.)
   ================================ */

/* Fond global neutre */
/* html, body { background:#eef1f6 !important; } */

html, body {
  height: 100%;
  margin: 0;                /* <- enlève la marge par défaut du navigateur */
background-image: radial-gradient(
    1200px 800px at 15% 10%, /* Taille de l'ellipse et point de départ */
    rgba(12, 17, 13, 0.67), /* Vert OQSF plus opaque au centre */
    rgba(14, 147, 40, 0.58) 60%, /* Vert OQSF moins opaque un peu plus loin */
    rgba(28, 215, 65, 0) 100% /* Entièrement transparent à la fin */
), url('<?= $heroUrl ?>') !important;
  overflow-x: hidden;       /* évite tout scroll horizontal */
}

/* --------- Carte du formulaire ---------- */
.login .login-panel{
  /* Carte moderne */
  background:#fff;
  border-radius:18px;
  border:1px solid rgba(13,38,76,.06);
  box-shadow: 0 24px 60px rgba(13, 38, 76, 0.12);
  overflow:hidden; /* pour le header/after arrondi */
  padding:28px 28px 22px;
  position:relative;
}

/* Petit bandeau haut (accent de marque) */
.login .login-panel::before{
  content:"";
  position:absolute; inset:0 0 auto 0; height:6px;
  background: linear-gradient(90deg,#0b5d3b 0%, #1f9d62 60%, #35c183 100%);
}

/* Titre + subtil sous-titre */
.login .login-panel h1{
  margin-top:10px;
  margin-bottom:6px;
  font-weight:800;
  color:#0d274c;
  letter-spacing:.2px;
  font-size: clamp(22px, 3.2vw, 32px);
}
.login .login-panel > p{
  margin-top:0;
  color:#6b7a90;
  font-size:14px;
}

/* Centrer la carte de login quand la colonne gauche est retirée */
  .login .main-body{
    display:flex;
    justify-content:center;
  }
  .login .col-right{
    max-width: 760px;   /* largeur max de la carte */
    margin: 0 auto;
  }
  /* Si une .col-left existe encore dans un layout parent, on la neutralise par sécurité */
  .login .col-left{ display:none !important; }

/* --------- Groupes de champs ---------- */
.login .login-content-form{
  margin-top:12px;
}

/* Labels plus nets */
.login label, .login .control-label{
  font-weight:600;
  color:#0d274c;
  margin-bottom:6px;
  font-size:13px;
}

/* Champs plus hauts & arrondis */
.login input[type="text"],
.login input[type="password"],
.login .select2-container .select2-choice,
.login .select2-selection--single{
  height:48px !important;
  border-radius:12px !important;
  border:1px solid #dfe3ea !important;
  background:#f9fbfd;
  transition: box-shadow .15s ease, border-color .15s ease, background .15s;
}

/* Focus accessible (anneau vert) */
.login input[type="text"]:focus,
.login input[type="password"]:focus{
  outline:none;
  border-color:#1f9d62 !important;
  box-shadow:0 0 0 4px rgba(31,157,98,.18) !important;
  background:#fff;
}

/* Select2 (langue) harmonisé */
.select2-container .select2-choice{
  display:flex; align-items:center; padding:0 14px !important;
}
.select2-container .select2-choice > .select2-chosen{
  line-height:48px !important;
}

/* Espacement entre champs */
.login .form-group, .login .control-group{
  margin-bottom:14px;
}

/* Message d’aide/liens */
.login a{ color:#0d7a54; text-decoration:none; }
.login a:hover{ text-decoration:underline; }

/* --------- Bouton primaire ---------- */
.login .btn.btn-primary{
  display:block;
  width:100%;
  height:48px;
  border-radius:12px;
  font-weight:700;
  letter-spacing:.2px;
  background:#1f9d62 !important;
  border-color:#1f9d62 !important;
  box-shadow: 0 8px 18px rgba(31,157,98,.22);
  transition: transform .06s ease, filter .12s ease;
}
.login .btn.btn-primary:hover{ filter:brightness(.96); }
.login .btn.btn-primary:active{ transform: translateY(1px); }

/* --------- Micro-détails ---------- */
.login .login-submit{ margin-top:6px; }
#language-selector{ margin-top:8px; }

/* --------- Bandeau brand au-dessus (si tu l'utilises toujours) ---------- */
.brand-header{
  display:flex; gap:24px; align-items:center;
  padding:18px 24px; margin:24px 24px 0px;
  background:#0c9e49; color:#fff;
  border-radius:14px;
  box-shadow:0 12px 30px rgba(0,0,0,.08);
}
.brand-logo{
  max-width: 320px;
  width: clamp(180px, 28vw, 340px);
  height:auto; display:block;
}
.brand-title{
  margin:0; font-weight:800; line-height:1.15;
  font-size: clamp(18px, 2.4vw, 28px);
}
.brand-sub{
  margin:.35rem 0 0; opacity:.9; font-size:13px;
}

/* --------- Responsive ---------- */
@media (max-width:768px){
  .brand-header{ margin:16px; border-radius:12px; padding:14px 16px; }
  .login .login-panel{ padding:22px 18px 18px; }
}
</style>


<!-- ============================================================
     OQSF — Bandeau brand (logo + intitulé)
     - <img> : rendu net, s’adapte naturellement
     - Si tu préfères un background-image, on peut switcher, mais <img> est mieux
     ============================================================ -->
<div class="brand-header">
  <img src="<?php echo CHtml::encode($logoUrl); ?>"
       alt="OQSF – Observatoire de la Qualité des Services Financiers"
       class="brand-logo" />
  <div>
    <h1 class="brand-title">Observatoire de la Qualité des Services Financiers</h1>
    <p class="brand-sub">Au service de votre sécurité financière — Burkina Faso</p>
  </div>
</div>

<noscript>If you see this you have probably JavaScript deactivated. LimeSurvey does not work without Javascript being activated in the browser!</noscript>

<div class="login">
  <div class="row main-body">
    
    <div class="col-12 col-xl col-right">
      <div class="login-panel">
        <h1><?php eT("Administration"); ?></h1>
        <p><?php eT("Log in"); ?></p>

        <!-- Form -->
        <?php echo CHtml::form(['admin/authentication/sa/login'], 'post', ['id' => 'loginform', 'name' => 'loginform']); ?>
        <div class="row login-content login-content-form">
          <div class="col-12">
            <?php
            $pluginNames = array_keys($pluginContent);
            if (!isset($defaultAuth)) {
              // Make sure we have a default auth, if not set, use the first one we find
              $defaultAuth = reset($pluginNames);
            }

            if (count($pluginContent) > 1) {
              $selectedAuth = App()->getRequest()->getParam('authMethod', $defaultAuth);
              if (!in_array($selectedAuth, $pluginNames)) {
                $selectedAuth = $defaultAuth;
              }
              ?>
              <label for='authMethod'><?php eT("Authentication method"); ?></label>
              <?php
              $possibleAuthMethods = [];
              foreach ($pluginNames as $plugin) {
                $info = App()->getPluginManager()->getPluginInfo($plugin);
                $methodName = call_user_func([$info['pluginClass'], 'getAuthMethodName']);
                $possibleAuthMethods[$plugin] = !empty($methodName) ? $methodName : $info['pluginName'];
              }
              $this->widget('yiiwheels.widgets.select2.WhSelect2', [
                'name'          => 'authMethod',
                'data'          => $possibleAuthMethods,
                'value'         => $selectedAuth,
                'pluginOptions' => [
                  'options' => ['onChange' => 'this.form.submit();']
                ]
              ]);
            } else {
              echo CHtml::hiddenField('authMethod', $defaultAuth);
              $selectedAuth = $defaultAuth;
            }
            if (isset($pluginContent[$selectedAuth])) {
              $blockData = $pluginContent[$selectedAuth];
              /* @var $blockData PluginEventContent */
              echo $blockData->getContent();
            }

            $aLangList = getLanguageDataRestricted(true);
            $languageData = [];

            $reqLang = App()->request->getParam('lang');
            if ($reqLang === null) {
              $languageData['default'] = gT('Default');
            } else {
              $languageData[$reqLang] = html_entity_decode(
                (string) $aLangList[$reqLang]['nativedescription'],
                ENT_NOQUOTES,
                'UTF-8'
              ) . " - " . $aLangList[$reqLang]['description'];
              $languageData['default'] = gT('Default');
              unset($aLangList[$reqLang]);
            }

            foreach ($aLangList as $sLangKey => $aLanguage) {
              $languageData[$sLangKey] = html_entity_decode(
                (string) $aLanguage['nativedescription'],
                ENT_NOQUOTES,
                'UTF-8'
              ) . " - " . $aLanguage['description'];
            }

            echo '<div id="language-selector">';
            echo CHtml::label(gT('Language'), 'loginlang');

            $this->widget('yiiwheels.widgets.select2.WhSelect2', [
              'name'          => 'loginlang',
              'data'          => $languageData,
              'value'         => $language,
              'pluginOptions' => [
                'htmlOptions' => ['id' => 'loginlang'],
              ]
            ]);
            ?>
            </div>
            <?php if (Yii::app()->getConfig("demoMode") === true && Yii::app()->getConfig("demoModePrefill") === true) { ?>
              <p><?php eT("Demo mode: Login credentials are prefilled - just click the Login button."); ?></p>
            <?php } ?>
          </div>
        </div>

        <!-- Buttons -->
        <div class="row login-submit login-content">
          <div class="col-12">
            <p>
              <input type='hidden' name='action' value='login' />
              <input type='hidden' id='width' name='width' value='' />
              <button type="submit" class="btn btn-primary" name='login_submit' value='login'><?php eT('Log in'); ?></button>
            </p>
            <?php if (Yii::app()->getConfig("display_user_password_in_email") === true) { ?>
              <a href='<?php echo $this->createUrl("admin/authentication/sa/forgotpassword"); ?>'><?php eT("Forgot your password?"); ?></a><br />
            <?php } ?>
          </div>
        </div>
        <?php echo CHtml::endForm(); ?>
      </div>
    </div>

    <?php //echo Yii::app()->getController()->renderPartial('/admin/authentication/sidebar'); ?>
  </div>
</div>

<!-- Set focus on user input -->
<script type='text/javascript'>
  $(document).ready(function() {
    $('#user').focus();
    $("#width").val($(window).width());
  });
  $(window).resize(function() {
    $("#width").val($(window).width());
  });
</script>
