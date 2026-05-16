<?php
/**
 * Script de génération des clés JWT RSA
 * Utilise l'API OpenSSL de PHP avec la configuration correcte
 * Exécuter avec : php generate_jwt_keys.php
 */

// Forcer le chemin du fichier de configuration OpenSSL
putenv('OPENSSL_CONF=C:\\Program Files\\PHP\\extras\\ssl\\openssl.cnf');

$passphrase = 'kanban_jwt_secret_2024';

// Essayer de trouver le fichier de config OpenSSL
$configPaths = [
    'C:\\Program Files\\PHP\\extras\\ssl\\openssl.cnf',
    'C:\\Program Files\\Common Files\\SSL\\openssl.cnf',
    'C:\\OpenSSL-Win64\\bin\\openssl.cfg',
    'C:\\xampp\\apache\\conf\\openssl.cnf',
];

$configPath = null;
foreach ($configPaths as $path) {
    if (file_exists($path)) {
        $configPath = $path;
        break;
    }
}

$config = [
    'digest_alg'       => 'sha512',
    'private_key_bits' => 4096,
    'private_key_type' => OPENSSL_KEYTYPE_RSA,
];

if ($configPath) {
    $config['config'] = $configPath;
    echo "Utilisation du config OpenSSL : $configPath\n";
} else {
    echo "Config OpenSSL non trouvé, utilisation par défaut...\n";
}

// Générer la paire de clés RSA
$res = openssl_pkey_new($config);
if (!$res) {
    $errors = [];
    while ($msg = openssl_error_string()) {
        $errors[] = $msg;
    }
    die("Erreur OpenSSL:\n" . implode("\n", $errors) . "\n");
}

// Exporter la clé privée avec le passphrase
$configExport = $configPath ? ['config' => $configPath] : [];
if (!openssl_pkey_export($res, $privateKey, $passphrase, $configExport)) {
    die("Impossible d'exporter la clé privée: " . openssl_error_string() . "\n");
}

// Extraire la clé publique
$details = openssl_pkey_get_details($res);
$publicKey = $details['key'];

// Créer le dossier si nécessaire
if (!is_dir('config/jwt')) {
    mkdir('config/jwt', 0700, true);
}

// Sauvegarder les clés
file_put_contents('config/jwt/private.pem', $privateKey);
file_put_contents('config/jwt/public.pem', $publicKey);

echo "✅ Clés JWT générées avec succès !\n";
echo "   - config/jwt/private.pem\n";
echo "   - config/jwt/public.pem\n";
echo "\nPassphrase utilisée : " . $passphrase . "\n";
echo "(Cette valeur doit correspondre à JWT_PASSPHRASE dans .env)\n";
