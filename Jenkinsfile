pipeline {
    agent any
    stages {
        stage('Installation') {
            steps {
                script {
                    def run = { cmd -> if (isUnix()) { sh cmd } else { bat cmd } }
                    run 'composer install --no-interaction --prefer-dist'
                    writeFile file: '.env', text: readFile('.env.example')
                    run 'php artisan key:generate'
                }
            }
        }
        stage('Tests') {
            steps {
                script {
                    if (isUnix()) { sh 'php artisan test' } else { bat 'php artisan test' }
                }
            }
        }
    }
}