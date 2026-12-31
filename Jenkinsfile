pipeline {
    agent any
    stages {
        stage('Installation') {
            steps {
                sh 'composer install --no-interaction --prefer-dist'
                sh 'cp .env.example .env'
                sh 'php artisan key:generate'
            }
        }
        stage('Tests') {
            steps {
                sh 'php artisan test'
            }
        }
    }
}