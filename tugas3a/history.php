<div class="box" style="width: 500px;"> <h2 style="color: #ec407a;">History Konversi</h2>

    <?php if (empty($_SESSION['history'])): ?>
        <p style="color: #757575; font-style: italic;">Belum ada data konversi.</p>
    <?php else: ?>

    <table>
        <thead>
            <tr>
                <th>Input</th>
                <th>Jenis Konversi</th>
                <th>Hasil</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($_SESSION['history'] as $h): ?>
            <tr>
                <td><?= htmlspecialchars($h['input']) ?></td>
                <td><?= htmlspecialchars($h['jenis']) ?></td>
                <td style="color: #2e7d32; font-weight: bold;"><?= htmlspecialchars($h['hasil']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <?php endif; ?>
</div>