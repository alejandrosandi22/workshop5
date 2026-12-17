<h1><?= html_escape($title) ?></h1>

<?= validation_errors() ?>

<?= form_open($action) ?>
  <p>
    <label for="name">Nombre</label>
    <input type="text" id="name" name="name" required value="<?= set_value('name', $course['name']) ?>">
  </p>
  <p>
    <label for="code">Código de curso</label>
    <input type="text" id="code" name="code" required value="<?= set_value('code', $course['code']) ?>">
  </p>
  <p>
    <label for="career_id">Carrera</label>
    <select id="career_id" name="career_id" required>
      <option value="">-- Seleccione --</option>
      <?php foreach ($careers as $career): ?>
        <option value="<?= $career['id'] ?>" <?= set_select('career_id', $career['id'], $career['id'] == $course['career_id']) ?>>
          <?= html_escape($career['id'] . ' - ' . $career['name']) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </p>
  <p>
    <label for="credits">Créditos</label>
    <input type="number" id="credits" name="credits" min="1" max="255" required value="<?= set_value('credits', $course['credits']) ?>">
  </p>
  <p>
    <label for="description">Descripción del curso</label>
    <textarea id="description" name="description" rows="4"><?= set_value('description', $course['description']) ?></textarea>
  </p>
  <button type="submit"><?= html_escape($button) ?></button>
  <a href="<?= site_url('courses') ?>">Cancelar</a>
<?= form_close() ?>
