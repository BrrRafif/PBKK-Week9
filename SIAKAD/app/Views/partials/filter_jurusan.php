<form method="get" class="form-inline">
    <label class="small text-gray-600 mr-2" for="filterJurusan">Jurusan</label>
    <select name="jurusan" id="filterJurusan" class="form-control form-control-sm" onchange="this.form.submit()">
        <option value="">Semua jurusan</option>
        <?php foreach ($jurusan as $j) : ?>
            <option value="<?= $j['id'] ?>" <?= (string) $filter === (string) $j['id'] ? 'selected' : '' ?>>
                <?= esc($j['kode'] . ' - ' . $j['nama']) ?>
            </option>
        <?php endforeach; ?>
    </select>
</form>
