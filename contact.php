<?php
// Formulaire de contact du site Studio Constance : envoie la demande par e-mail.
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  echo json_encode(['ok' => false]);
  exit;
}

// Champ piège anti-robots : rempli = robot, on fait semblant que tout va bien.
if (!empty($_POST['site'])) {
  echo json_encode(['ok' => true]);
  exit;
}

$destinataire = 'hello@studio-constance.com';

$nom   = trim($_POST['nom'] ?? '');
$email = trim($_POST['email'] ?? '');
if ($nom === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
  http_response_code(422);
  echo json_encode(['ok' => false]);
  exit;
}

$champs = [
  'nom' => 'Nom', 'entreprise' => 'Entreprise', 'email' => 'E-mail', 'telephone' => 'Téléphone',
  'offres' => 'Intéressé·e par', 'periode' => 'Période souhaitée', 'lieu' => 'Lieu du tournage',
  'source' => 'M\'a connue via', 'message' => 'Message',
];
$texte = "Nouvelle demande depuis le site studio-constance.com\n\n";
foreach ($champs as $cle => $libelle) {
  $valeur = trim(str_replace("\r", '', (string)($_POST[$cle] ?? '')));
  if ($valeur !== '') {
    $texte .= $libelle . " : " . mb_substr($valeur, 0, 5000) . "\n";
  }
}

$sujet   = '=?UTF-8?B?' . base64_encode('Nouvelle demande · ' . mb_substr($nom, 0, 80)) . '?=';
$replyTo = str_replace(["\r", "\n"], '', $email);
$entetes = "From: Site Studio Constance <" . $destinataire . ">\r\n"
         . "Reply-To: " . $replyTo . "\r\n"
         . "Content-Type: text/plain; charset=UTF-8\r\n";

$envoye = mail($destinataire, $sujet, $texte, $entetes);
echo json_encode(['ok' => (bool)$envoye]);
