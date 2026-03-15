<?php
/**
 * @var array $form
 * @var string $error
 */
?>
<h1>Add Field to <?= htmlspecialchars($form['name']) ?></h1>

<p>
    <a class="btn btn-secondary" href="/admin/forms/<?= $form['id'] ?>/fields">← Back to fields</a>
</p>

<?php if (!empty($error)): ?>
    <div class="alert alert-error">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-header">New field</div>
    <div class="card-body">
        <form method="post" action="/admin/forms/<?= $form['id'] ?>/fields/create">
            <input type="hidden" name="csrf_token" value="<?= \App\Helpers::generateCsrfToken() ?>" />

            <div class="form-group">
                <label>Type</label>
                <select name="type" required>
                    <option value="text">Text</option>
                    <option value="email">Email</option>
                    <option value="number">Number</option>
                    <option value="textarea">Textarea</option>
                    <option value="file">File</option>
                    <option value="dropdown">Dropdown</option>
                    <option value="radio">Radio</option>
                    <option value="checkbox">Checkbox</option>
                </select>
            </div>

            <div class="form-group">
                <label>Label</label>
                <input name="label" type="text" required />
            </div>

            <div class="form-group" id="placeholder-group">
                <label>Placeholder</label>
                <input name="placeholder" type="text" />
            </div>

            <div class="form-group">
                <label class="checkbox-row">
                    <input name="required" type="checkbox" />
                    <span>Required</span>
                </label>
            </div>

            <div class="form-group" id="options-group" style="display: none;">
                <label>Options</label>
                <div id="options-list"></div>
                <button type="button" id="add-option" class="btn btn-secondary" style="margin-top: 8px;">Add option</button>
                <textarea name="options" id="options-hidden" style="display: none;"></textarea>
            </div>

            <div class="form-group">
                <label>Sort order</label>
                <input name="sort_order" type="number" value="0" />
            </div>

            <button type="submit" class="btn btn-primary">Add Field</button>
        </form>
    </div>
</div>

<script>
(function() {
  const typeSelect = document.querySelector('select[name="type"]');
  const optionsGroup = document.getElementById('options-group');
  const optionsList = document.getElementById('options-list');
  const optionsHidden = document.getElementById('options-hidden');
  const addButton = document.getElementById('add-option');

  const optionTypes = new Set(['dropdown', 'radio', 'checkbox']);
  const placeholderGroup = document.getElementById('placeholder-group');

  function createOptionInput(value = '') {
    const wrapper = document.createElement('div');
    wrapper.className = 'option-row';

    const input = document.createElement('input');
    input.type = 'text';
    input.className = 'option-input';
    input.value = value;
    input.style.width = '100%';
    input.style.marginBottom = '6px';

    wrapper.appendChild(input);
    optionsList.appendChild(wrapper);

    return input;
  }

  function syncHiddenOptions() {
    const values = Array.from(optionsList.querySelectorAll('.option-input'))
      .map(i => i.value.trim())
      .filter(Boolean);

    optionsHidden.value = values.join('\n');
  }

  function ensureOneEmptyOption() {
    const inputs = Array.from(optionsList.querySelectorAll('.option-input'));
    if (inputs.length === 0 || inputs.some(i => i.value.trim() === '')) {
      return;
    }
    createOptionInput('');
  }

  function renderOptionsFromHidden() {
    optionsList.innerHTML = '';
    const text = optionsHidden.value.trim();
    const values = text ? text.split('\n').map(v => v.trim()).filter(Boolean) : [];
    values.forEach(v => createOptionInput(v));
    createOptionInput('');
  }

  function updateOptionsVisibility() {
    const type = typeSelect.value;

    if (optionTypes.has(type)) {
      optionsGroup.style.display = 'block';
      if (optionsList.children.length === 0) {
        renderOptionsFromHidden();
      }
      ensureOneEmptyOption();
    } else {
      optionsGroup.style.display = 'none';
    }

    placeholderGroup.style.display = type === 'file' ? 'none' : 'block';
  }

  typeSelect.addEventListener('change', () => {
    updateOptionsVisibility();
  });

  addButton.addEventListener('click', () => {
    createOptionInput('');
  });

  document.querySelector('form').addEventListener('submit', () => {
    syncHiddenOptions();
  });

  updateOptionsVisibility();
})();
</script>
