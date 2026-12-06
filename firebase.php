<?php
require __DIR__ . '/vendor/autoload.php';

use Google\Cloud\Firestore\FirestoreClient;

$credentialsPath = getenv('GOOGLE_APPLICATION_CREDENTIALS');
if ($credentialsPath === false || $credentialsPath === '') {
    $credentialsPath = __DIR__ . '/firebase-credentials.json';
}
putenv('GOOGLE_APPLICATION_CREDENTIALS=' . $credentialsPath);

function getFirestore(): FirestoreClient {
    static $db = null;
    if ($db === null) {
        $db = new FirestoreClient([
            'projectId' => getenv('FIREBASE_PROJECT_ID') ?: 'sakaybangka-your-project-id',
        ]);
    }
    return $db;
}