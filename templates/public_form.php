<?php
/**
 * @var array $form
 * @var array $fields
 * @var array $errors
 * @var array $values
 */
?>
<div class="card">
    <div class="card-header"><?= htmlspecialchars($form['name']) ?></div>
    <div class="card-body">
        <?php if (!empty($form['description'])): ?>
            <p><?= nl2br(htmlspecialchars($form['description'])) ?></p>
        <?php endif; ?>

        <form method="post" action="/form/<?= htmlspecialchars($form['public_slug']) ?>" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= \App\Helpers::generateCsrfToken() ?>" />

            <?php foreach ($fields as $field):
                $fieldName = 'field_' . $field['id'];
                $value = $values[$field['id']] ?? '';
                $error = $errors[$field['id']] ?? '';
                $required = $field['required'] ? 'required' : '';
                ?>

                <div class="form-group">
                    <label>
                        <?= htmlspecialchars($field['label']) ?>
                        <?php if ($field['required']): ?>
                            <span class="required-star">*</span>
                        <?php endif; ?>
                    </label>

                    <?php if ($field['type'] === 'textarea'): ?>
                        <textarea name="<?= htmlspecialchars($fieldName) ?>" <?= $required ?> rows="4"></textarea>
                    <?php elseif ($field['type'] === 'dropdown'): ?>
                        <?php $options = json_decode($field['options_json'] ?? '[]', true) ?: []; ?>
                        <select name="<?= htmlspecialchars($fieldName) ?>" <?= $required ?> >
                            <option value="">-- Select --</option>
                            <?php foreach ($options as $option): ?>
                                <option value="<?= htmlspecialchars($option) ?>" <?= $value === $option ? 'selected' : '' ?>><?= htmlspecialchars($option) ?></option>
                            <?php endforeach; ?>
                        </select>
                    <?php elseif ($field['type'] === 'radio'): ?>
                        <?php $options = json_decode($field['options_json'] ?? '[]', true) ?: []; ?>
                        <?php foreach ($options as $option): ?>
                            <label class="block-label">
                                <input type="radio" name="<?= htmlspecialchars($fieldName) ?>" value="<?= htmlspecialchars($option) ?>" <?= $value === $option ? 'checked' : '' ?> <?= $required ?> />
                                <?= htmlspecialchars($option) ?>
                            </label>
                        <?php endforeach; ?>
                    <?php elseif ($field['type'] === 'checkbox'): ?>
                        <?php $options = json_decode($field['options_json'] ?? '[]', true) ?: []; ?>
                        <?php $checkedValues = is_string($value) ? explode(', ', $value) : (array)$value; ?>
                        <?php foreach ($options as $option): ?>
                            <label class="block-label">
                                <input type="checkbox" name="<?= htmlspecialchars($fieldName) ?>[]" value="<?= htmlspecialchars($option) ?>" <?= in_array($option, $checkedValues, true) ? 'checked' : '' ?> />
                                <?= htmlspecialchars($option) ?>
                            </label>
                        <?php endforeach; ?>
                    <?php elseif ($field['type'] === 'file'): ?>
                        <input
                            name="<?= htmlspecialchars($fieldName) ?>"
                            type="file"
                            <?= $required ?>
                        />
                    <?php else: ?>
                        <input
                            name="<?= htmlspecialchars($fieldName) ?>"
                            type="<?= htmlspecialchars($field['type'] === 'number' ? 'number' : ($field['type'] === 'email' ? 'email' : 'text')) ?>"
                            value="<?= htmlspecialchars($value) ?>"
                            placeholder="<?= htmlspecialchars($field['placeholder'] ?? '') ?>"
                            <?= $required ?>
                        />
                    <?php endif; ?>

                    <?php if ($error): ?>
                        <div class="field-error"><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>

            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>
</div>
