<div class="form-group">
    <label for="<?= e($formId) ?>-member">Miembro</label>
    <select id="<?= e($formId) ?>-member" name="member_id" required>
        <option value="">Selecciona un miembro</option>
        <?php foreach ($members as $memberOption) : ?>
            <option value="<?= e($memberOption['id']) ?>"
                <?= $selectedMemberId === (int) $memberOption['id'] ? 'selected' : '' ?>>
                <?= e($memberOption['name'] . ' (' . $memberOption['email'] . ')') ?>
            </option>
        <?php endforeach; ?>
    </select>
</div>
