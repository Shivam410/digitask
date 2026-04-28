# Laravel RESTful API Implementation TODO

## Plan Status
- [x] Plan created and approved by user

## Implementation Steps

### 1. Dependencies & Setup
- [x] Install Laravel Sanctum (`composer require laravel/sanctum`)
- [x] Publish Sanctum config (`php artisan vendor:publish --tag=sanctum-config`)
- [x] Publish Sanctum migrations (`php artisan vendor:publish --tag=sanctum-migrations`)
- [ ] Run migrations (`php artisan migrate`)

### 2. Core Configuration
- [x] Update bootstrap/app.php (add API routes + Sanctum middleware)
- [x] Create routes/api.php

### 3. Database
 - [x] Create Task migration (`php artisan make:migration create_tasks_table`)
 - [x] Run migration (`php artisan migrate`)
- [ ] Create UserSeeder / DatabaseSeeder (test user)
- [ ] Run seeder (`php artisan db:seed`)

### 4. Models
- [x] Update app/Models/User.php (add HasApiTokens)
- [ ] Create app/Models/Task.php

### 5. Controllers
- [ ] Create app/Http/Controllers/Api/AuthController.php
- [ ] Create app/Http/Controllers/Api/TaskController.php
- [ ] Create app/Http/Controllers/Api/ExternalController.php

### 6. Form Requests
- [ ] Create app/Http/Requests/Api/Auth/RegisterRequest.php
- [ ] Create app/Http/Requests/Api/Auth/LoginRequest.php
- [ ] Create app/Http/Requests/Api/Task/StoreTaskRequest.php
- [ ] Create app/Http/Requests/Api/Task/UpdateTaskRequest.php

### 7. Resources
- [ ] Create app/Http/Resources/TaskResource.php
- [ ] Create app/Http/Resources/ExternalPostResource.php

### 8. Services
- [ ] Create app/Services/ApiResponseService.php

### 9. Additional Files
- [ ] Update .env.example
- [ ] Create postman_collection.json

### 10. Testing
- [ ] php artisan serve
- [ ] Test all endpoints

*Update this file after each completed step.*
