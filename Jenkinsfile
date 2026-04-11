pipeline {
    agent any

    stages {
        stage('Pull du code') {
            steps {
                git branch: 'ba_hadiyatou_burger', 
                    url: 'https://github.com/Diyatou/hadiya_ba_isi_burger.git'
            }
        }

        stage('Installation des dépendances') {
            steps {
                // On remplace 'sh' par 'bat' pour Windows
                bat 'composer install --no-interaction --prefer-dist'
            }
        }

        stage('Création Image Docker') {
            steps {
                // On remplace 'sh' par 'bat' ici aussi
                bat 'docker build -t isi-burger-app .'
            }
        }
    }
}