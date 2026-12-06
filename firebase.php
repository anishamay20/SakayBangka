<?php
require __DIR__ . '/../vendor/autoload.php';

use Google\Cloud\Firestore\FirestoreClient;

putenv('GOOGLE_APPLICATION_CREDENTIALS=' . __DIR__ . '/firebase-credentials.json');

function getFirestore(): FirestoreClient {
    static $db = null;
    if ($db === null) {
        $db = new FirestoreClient([
            'projectId' => 'sakaybangka-your-project-id',
        ]);
    }
    return $db;
}