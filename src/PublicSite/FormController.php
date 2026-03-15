<?php

namespace App\PublicSite;

use App\Helpers;
use App\Models\FieldModel;
use App\Models\FormModel;
use App\Models\SubmissionModel;
use App\Models\SubmissionValueModel;

class FormController
{
    private FormModel $formModel;
    private FieldModel $fieldModel;
    private SubmissionModel $submissionModel;
    private SubmissionValueModel $valueModel;

    public function __construct()
    {
        $this->formModel = new FormModel();
        $this->fieldModel = new FieldModel();
        $this->submissionModel = new SubmissionModel();
        $this->valueModel = new SubmissionValueModel();
    }

    public function show(string $slug): void
    {
        $form = $this->formModel->getBySlug($slug);
        if (!$form) {
            http_response_code(404);
            echo 'Form not found.';
            return;
        }

        $fields = $this->fieldModel->getByFormId((int)$form['id']);
        Helpers::render('public_form.php', [
            'form' => $form,
            'fields' => $fields,
            'errors' => [],
            'values' => [],
        ]);
    }

    public function submit(string $slug): void
    {
        $form = $this->formModel->getBySlug($slug);
        if (!$form) {
            http_response_code(404);
            echo 'Form not found.';
            return;
        }

        $token = $_POST['csrf_token'] ?? '';
        if (!\App\Helpers::validateCsrfToken($token)) {
            http_response_code(400);
            echo 'Invalid CSRF token.';
            return;
        }

        $fields = $this->fieldModel->getByFormId((int)$form['id']);
        $errors = [];
        $values = [];
        $uploadedValues = [];

        $uploadDir = realpath(__DIR__ . '/../../uploads');
        if ($uploadDir === false) {
            $uploadDir = __DIR__ . '/../../uploads';
        }
        if (!is_dir($uploadDir)) {
            @mkdir($uploadDir, 0755, true);
        }

        foreach ($fields as $field) {
            $name = 'field_' . $field['id'];
            $value = $_POST[$name] ?? '';

            if ($field['type'] === 'file') {
                $file = $_FILES[$name] ?? null;
                $value = '';

                if ($file && isset($file['error']) && $file['error'] === UPLOAD_ERR_OK) {
                    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                    $safe = bin2hex(random_bytes(8));
                    $filename = $safe . ($ext ? ('.' . $ext) : '');
                    $dest = rtrim($uploadDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $filename;

                    if (move_uploaded_file($file['tmp_name'], $dest)) {
                        $value = 'uploads/' . $filename;
                    }
                }

                if ($field['required'] && $value === '') {
                    $errors[$field['id']] = 'This field is required.';
                }

                $uploadedValues[$field['id']] = $value;
                $values[$field['id']] = '';
                continue;
            }

            if ($field['required'] && trim((string)$value) === '') {
                $errors[$field['id']] = 'This field is required.';
            }

            if ($field['type'] === 'email' && trim((string)$value) !== '' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                $errors[$field['id']] = 'Please enter a valid email address.';
            }

            // Prevent duplicate submissions using the same email for the same form.
            if ($field['type'] === 'email' && trim((string)$value) !== '' && $this->valueModel->existsForFormFieldValue((int)$form['id'], (int)$field['id'], (string)$value)) {
                $errors[$field['id']] = 'This email has already been used for this form.';
            }

            if ($field['type'] === 'number' && trim((string)$value) !== '' && !is_numeric($value)) {
                $errors[$field['id']] = 'Please enter a valid number.';
            }

            $values[$field['id']] = is_array($value) ? implode(', ', $value) : (string)$value;
        }

        if (!empty($errors)) {
            Helpers::render('public_form.php', [
                'form' => $form,
                'fields' => $fields,
                'errors' => $errors,
                'values' => $values,
            ]);
            return;
        }

        $ip = $_SERVER['REMOTE_ADDR'] ?? null;
        $ua = $_SERVER['HTTP_USER_AGENT'] ?? null;
        $submissionId = $this->submissionModel->create((int)$form['id'], $ip, $ua);

        foreach ($fields as $field) {
            $value = $uploadedValues[$field['id']] ?? null;

            if ($field['type'] !== 'file') {
                $name = 'field_' . $field['id'];
                $value = $_POST[$name] ?? null;

                if (is_array($value)) {
                    $value = implode(', ', $value);
                }
            }

            $this->valueModel->create($submissionId, (int)$field['id'], $value);
        }

        Helpers::render('public_form_success.php', [
            'form' => $form,
        ]);
    }
}
