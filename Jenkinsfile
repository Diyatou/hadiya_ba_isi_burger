pipeline {
    agent any

    stages {
        // POINT 2 : Pull du code depuis GitHub
        stage('Pull du code') {
            steps {
                git branch: 'ba_hadiyatou_burger', 
                    url: 'https://github.com/Diyatou/hadiya_ba_isi_burger.git'
            }
        }

        // POINT 3 : Installation des dépendances Laravel
        stage('Installation des dépendances') {
            steps {
                // On utilise composer pour installer les librairies PHP
                sh 'composer install --no-interaction --prefer-dist'
            }
        }

        // POINT 4 : Création d'une image Docker
        stage('Création Image Docker') {
            steps {
                // On build l'image avec le tag isi-burger-app
                sh 'docker build -t isi-burger-app .'
            }
        }
    }
}