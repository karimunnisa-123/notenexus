pipeline {
    agent any

    environment {
        DOCKER_HUB_USER = 'sanashaik123'   // your Docker Hub username
        IMAGE_NAME = 'notenexus'
    }

    stages {
        stage('Checkout') {
            steps {
                git branch: 'main', url: 'https://github.com/karimunnisa-123/notenexus.git'
            }
        }

        stage('Build with Maven') {
            steps {
                bat 'mvn clean package -DskipTests'
            }
        }

        stage('Build Docker Image') {
            steps {
                bat "docker build -t %DOCKER_HUB_USER%/%IMAGE_NAME% ."
            }
        }

        stage('Push to Docker Hub') {
            steps {
                withCredentials([usernamePassword(credentialsId: 'docker-hub-creds', usernameVariable: 'USERNAME', passwordVariable: 'PASSWORD')]) {
                    bat """
                    docker login -u %USERNAME% -p %PASSWORD%
                    docker push %USERNAME%/%IMAGE_NAME%
                    """
                }
            }
        }

        stage('Run Container') {
            steps {
                bat 'docker run -d -p 8080:8080 --name notenexus-container sanashaik123/notenexus'
            }
        }
    }
}
