<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<style>
    @page { margin: 28px 32px 48px; }
    body { font-family: "DejaVu Sans", sans-serif; font-size: 10px; color: #1f2937; }
    .kop { border-bottom: 3px solid #3730a3; padding-bottom: 8px; margin-bottom: 14px; }
    .kop .org { font-size: 18px; font-weight: bold; color: #3730a3; }
    .kop .sub { color: #6b7280; font-size: 9px; }
    h1 { font-size: 14px; text-align: center; margin: 0 0 4px; text-transform: uppercase; }
    .meta { text-align: center; color: #4b5563; margin-bottom: 12px; }
    table.data { width: 100%; border-collapse: collapse; }
    table.data th { background: #3730a3; color: #fff; padding: 5px 6px; text-align: left; font-size: 9px; }
    table.data td { padding: 4px 6px; border-bottom: 1px solid #e5e7eb; vertical-align: top; }
    table.data tr:nth-child(even) td { background: #f5f5fb; }
    .r { text-align: right; } .c { text-align: center; }
    tr.total td { font-weight: bold; background: #fde68a !important; border-top: 2px solid #3730a3; }
    .ringkas { margin-top: 12px; width: 50%; }
    .ringkas td { padding: 3px 6px; }
    .ttd { margin-top: 36px; width: 220px; float: right; text-align: center; }
    footer { position: fixed; bottom: -32px; left: 0; right: 0; font-size: 8px; color: #9ca3af; border-top: 1px solid #e5e7eb; padding-top: 4px; }
</style>
</head>
<body>
<footer>Dicetak dari OrgSpace pada <?= esc($dicetak) ?> oleh <?= esc($oleh) ?></footer>
<div class="kop">
    <div class="org">OrgSpace</div>
    <div class="sub">Student Organization Management System</div>
</div>
<h1><?= esc($judul) ?></h1>
<?= $this->renderSection('isi') ?>
<div class="ttd">
    Mengetahui,<br><br><br><br>
    <strong><?= esc($oleh) ?></strong>
</div>
</body>
</html>
