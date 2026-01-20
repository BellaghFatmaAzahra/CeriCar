<?php

return [
    'class' => 'yii\db\Connection',
    'dsn' => 'pgsql:host=pedago01c.univ-avignon.fr;port=5432;dbname=etd', // <-- ta base utilisateur
    'username' => 'uapv2400392',  // ton login
    'password' => 'THLoZZ',        // ton mot de passe
    'charset' => 'utf8',

    // Utiliser le schéma fredouil
    'schemaMap' => [
        'pgsql' => [
            'class' => 'yii\db\pgsql\Schema',
            'defaultSchema' => 'fredouil',
        ],
    ],

    // Définir le schéma par défaut après ouverture de connexion
    'on afterOpen' => function($event) {
        $event->sender->createCommand("SET search_path TO fredouil")->execute();
    },

    // Options de cache si nécessaire
    // 'enableSchemaCache' => true,
    // 'schemaCacheDuration' => 60,
    // 'schemaCache' => 'cache',
];
