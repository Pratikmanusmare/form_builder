<?php

require_once __DIR__ . '/../src/Database.php';
require_once __DIR__ . '/../src/Router.php';

use App\Admin\FormController;
use App\Auth\AuthController;
use App\Auth\AuthMiddleware;
use App\Helpers;
use App\Router;

spl_autoload_register(static function ($class) {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/../src/';

    if (strncmp($prefix, $class, strlen($prefix)) !== 0) {
        return;
    }

    $relative = substr($class, strlen($prefix));
    $file = $baseDir . str_replace('\\', '/', $relative) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

$router = new Router();

$router->add('GET', '/', function () {
    header('Location: /admin');
    exit;
});

// Admin login
$router->add('GET', '/admin/login', function () {
    $controller = new AuthController();
    $controller->showLogin();
});

$router->add('POST', '/admin/login', function () {
    $controller = new AuthController();
    $controller->login();
});

$router->add('GET', '/admin/logout', function () {
    $controller = new AuthController();
    $controller->logout();
});

// Admin dashboard 
$router->add('GET', '/admin', function () {
    session_start();
    $user = AuthMiddleware::requireSession();

    if (!$user) {
        Helpers::redirect('/admin/login');
    }

    Helpers::redirect('/admin/forms');
});

// Admin forms management
$router->add('GET', '/admin/forms', function () {
    $controller = new FormController();
    $controller->index();
});

$router->add('GET', '/admin/forms/create', function () {
    $controller = new FormController();
    $controller->createForm();
});

$router->add('POST', '/admin/forms/create', function () {
    $controller = new FormController();
    $controller->createForm();
});

$router->add('GET', '/admin/forms/{id}/edit', function ($id) {
    $controller = new FormController();
    $controller->editForm((int)$id);
});

$router->add('POST', '/admin/forms/{id}/edit', function ($id) {
    $controller = new FormController();
    $controller->editForm((int)$id);
});

$router->add('GET', '/admin/forms/{id}/delete', function ($id) {
    $controller = new FormController();
    $controller->deleteForm((int)$id);
});

$router->add('GET', '/admin/forms/{id}/fields', function ($id) {
    $controller = new FormController();
    $controller->manageFields((int)$id);
});

$router->add('GET', '/admin/forms/{id}/fields/create', function ($id) {
    $controller = new FormController();
    $controller->addField((int)$id);
});

$router->add('POST', '/admin/forms/{id}/fields/create', function ($id) {
    $controller = new FormController();
    $controller->addField((int)$id);
});

$router->add('GET', '/admin/forms/{id}/fields/{fieldId}/edit', function ($formId, $fieldId) {
    $controller = new FormController();
    $controller->editField((int)$formId, (int)$fieldId);
});

$router->add('POST', '/admin/forms/{id}/fields/{fieldId}/edit', function ($formId, $fieldId) {
    $controller = new FormController();
    $controller->editField((int)$formId, (int)$fieldId);
});

$router->add('GET', '/admin/forms/{id}/fields/{fieldId}/edit', function ($formId, $fieldId) {
    $controller = new FormController();
    $controller->editField((int)$formId, (int)$fieldId);
});

$router->add('POST', '/admin/forms/{id}/fields/{fieldId}/edit', function ($formId, $fieldId) {
    $controller = new FormController();
    $controller->editField((int)$formId, (int)$fieldId);
});

$router->add('GET', '/admin/forms/{id}/fields/{fieldId}/move/{direction}', function ($formId, $fieldId, $direction) {
    $controller = new FormController();
    $controller->moveField((int)$formId, (int)$fieldId, $direction);
});

$router->add('GET', '/admin/forms/{id}/fields/{fieldId}/delete', function ($formId, $fieldId) {
    $controller = new FormController();
    $controller->deleteField((int)$fieldId);
});

// Submissions
$router->add('GET', '/admin/forms/{id}/submissions', function ($id) {
    $controller = new FormController();
    $controller->listSubmissions((int)$id);
});

$router->add('GET', '/admin/forms/{id}/submissions/export', function ($id) {
    $controller = new FormController();
    $controller->exportSubmissions((int)$id);
});

$router->add('GET', '/admin/forms/{id}/submissions/{submissionId}', function ($id, $submissionId) {
    $controller = new FormController();
    $controller->viewSubmission((int)$id, (int)$submissionId);
});

// Public form renderer
$router->add('GET', '/form/{slug}', function ($slug) {
    $controller = new App\PublicSite\FormController();
    $controller->show($slug);
});

$router->add('POST', '/form/{slug}', function ($slug) {
    $controller = new App\PublicSite\FormController();
    $controller->submit($slug);
});

// API login (JWT)
$router->add('POST', '/api/auth/login', function () {
    $controller = new AuthController();
    $controller->apiLogin();
});

// API forms (protected with JWT)
$router->add('GET', '/api/forms', function () {
    $controller = new App\Api\FormApiController();
    $controller->listForms();
});

$router->add('POST', '/api/forms', function () {
    $controller = new App\Api\FormApiController();
    $controller->createForm();
});

$router->add('GET', '/api/forms/{id}', function ($id) {
    $controller = new App\Api\FormApiController();
    $controller->getForm((int)$id);
});

$router->add('PUT', '/api/forms/{id}', function ($id) {
    $controller = new App\Api\FormApiController();
    $controller->updateForm((int)$id);
});

$router->add('DELETE', '/api/forms/{id}', function ($id) {
    $controller = new App\Api\FormApiController();
    $controller->deleteForm((int)$id);
});

$router->add('GET', '/api/forms/{id}/fields', function ($id) {
    $controller = new App\Api\FormApiController();
    $controller->listFields((int)$id);
});

$router->add('POST', '/api/forms/{id}/fields', function ($id) {
    $controller = new App\Api\FormApiController();
    $controller->createField((int)$id);
});

$router->add('PUT', '/api/forms/{id}/fields/{fieldId}', function ($id, $fieldId) {
    $controller = new App\Api\FormApiController();
    $controller->updateField((int)$id, (int)$fieldId);
});

$router->add('DELETE', '/api/forms/{id}/fields/{fieldId}', function ($id, $fieldId) {
    $controller = new App\Api\FormApiController();
    $controller->deleteField((int)$id, (int)$fieldId);
});

$router->add('GET', '/api/forms/{id}/submissions', function ($id) {
    $controller = new App\Api\FormApiController();
    $controller->listSubmissions((int)$id);
});

$router->add('GET', '/api/forms/{id}/submissions/{submissionId}', function ($id, $submissionId) {
    $controller = new App\Api\FormApiController();
    $controller->getSubmission((int)$id, (int)$submissionId);
});

$router->dispatch();
