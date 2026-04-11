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
                bat 'composer install --no-interaction --prefer-dist'
            }
        }

        stage('Création Image Docker') {
            steps {
                bat 'docker build -t isi-burger-app .'
            }
        }
        stage('Push sur Docker Hub') {
            steps {
                withCredentials([usernamePassword(credentialsId: 'docker-hub-id', usernameVariable: 'DOCKER_USER', passwordVariable: 'DOCKER_PASS')]) {
                    
                    echo "Connexion à Docker Hub..."
                    bat "docker login -u %DOCKER_USER% -p %DOCKER_PASS%"
                    
                    echo "Tagging de l'image..."
                    bat "docker tag isi-burger-app %DOCKER_USER%/hadiya_ba_isi_burger:latest"
                    
                    echo "Envoi de l'image..."
                    bat "docker push %DOCKER_USER%/hadiya_ba_isi_burger:latest"
                }
            }
        }
    } 
} 