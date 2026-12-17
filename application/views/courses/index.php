<h1>Cursos</h1>

<p><a class="button" href="<?= site_url('courses/create') ?>">Crear curso</a></p>

<?php if (empty($courses)): ?>
  <p>No hay cursos registrados.</p>
<?php else: ?>
  <table>
    <thead>
      <tr>
        <th>Nombre</th>
        <th>Código</th>
        <th>Carrera</th>
        <th>Créditos</th>
        <th>Descripción</th>
        <th>Opciones</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($courses as $course): ?>
        <tr>
          <td><?= html_escape($course['name']) ?></td>
          <td><?= html_escape($course['code']) ?></td>
          <td><?= html_escape($course['career_id'] . ' - ' . $course['career_name']) ?></td>
          <td><?= html_escape($course['credits']) ?></td>
          <td><?= html_escape($course['description']) ?></td>
          <td class="actions">
            <a class="button" href="<?= site_url('courses/edit/' . $course['id']) ?>">Editar</a>
            <?= form_open('courses/delete/' . $course['id'], array('onsubmit' => "return confirm('¿Eliminar este curso?');")) ?>
              <button type="submit">Eliminar</button>
            <?= form_close() ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
<?php endif; ?>
