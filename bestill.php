<?php
require __DIR__.'/includes/config.php';
$pageTitle='Be om veiledning'; $success=false; $error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    $name=trim($_POST['name']??''); $email=trim($_POST['email']??''); $class=trim($_POST['class']??''); $topic=trim($_POST['topic']??''); $message=trim($_POST['message']??''); $date=$_POST['preferred_date']??'';
    if ($name==='' || !filter_var($email,FILTER_VALIDATE_EMAIL) || $class==='' || $topic==='' || $date==='') $error='Kontroller at alle obligatoriske felt er fylt ut og at e-postadressen er gyldig.';
    elseif (strlen($name)>100 || strlen($email)>150 || strlen($class)>30 || strlen($message)>3000) $error='Et eller flere felt er for lange.';
    elseif ($date < date('Y-m-d')) $error='Velg dagens dato eller en dato fram i tid.';
    else {
        try { $stmt=db()->prepare('INSERT INTO requests (name,email,class,topic,message,preferred_date,status) VALUES (?,?,?,?,?,?,?)'); $stmt->execute([$name,$email,$class,$topic,$message,$date,'Ny']); $success=true; }
        catch (Throwable $e) { $error='Forespørselen kunne ikke lagres akkurat nå. Prøv igjen senere.'; }
    }
}
require __DIR__.'/includes/header.php'; ?>
<section class="page-hero"><div class="container"><div class="eyebrow">Ta kontakt</div><h1>Be om veiledning</h1><p class="muted">Fyll ut skjemaet, så kan skolen følge opp forespørselen. Innsendingen er en forespørsel, ikke en bekreftet avtale.</p></div></section>
<section class="section"><div class="container"><div class="form-card">
<?php if ($success): ?><div class="notice"><strong>Forespørselen er registrert.</strong><br>Dette er en prototype. I en produksjonsløsning må skolen bekrefte hvordan og når du blir kontaktet.</div><a class="btn" href="index.php">Til forsiden</a>
<?php else: ?><?php if($error): ?><div class="notice error"><?=e($error)?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><div class="form-grid"><div class="field"><label for="name">Navn *</label><input id="name" name="name" maxlength="100" required value="<?=e($_POST['name']??'')?>"></div><div class="field"><label for="email">E-post *</label><input id="email" type="email" name="email" maxlength="150" required value="<?=e($_POST['email']??'')?>"></div><div class="field"><label for="class">Klasse *</label><input id="class" name="class" maxlength="30" placeholder="F.eks. 2INF" required value="<?=e($_POST['class']??'')?>"></div><div class="field"><label for="topic">Hva ønsker du hjelp med? *</label><select id="topic" name="topic" required><option value="">Velg tema</option><?php foreach(['Valg av utdanning','Valg av yrke','Søknad og opptak','Jobbsøking','Finansiering','Annet'] as $t): ?><option <?=($_POST['topic']??'')===$t?'selected':''?>><?=e($t)?></option><?php endforeach; ?></select></div><div class="field"><label for="preferred_date">Ønsket dato *</label><input id="preferred_date" type="date" name="preferred_date" min="<?=date('Y-m-d')?>" required value="<?=e($_POST['preferred_date']??'')?>"></div><div class="field full"><label for="message">Melding (valgfritt)</label><textarea id="message" name="message" maxlength="3000" placeholder="Skriv kort hva du ønsker å snakke om."><?=e($_POST['message']??'')?></textarea></div></div><p class="small">Ikke skriv sensitive personopplysninger i meldingsfeltet. Bruk skolens godkjente kanaler dersom saken krever sikker kommunikasjon.</p><button class="btn" type="submit">Send forespørsel →</button></form><?php endif; ?></div></div></section>
<?php require __DIR__.'/includes/footer.php'; ?>
