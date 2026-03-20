<x-layout>
	@if (!$city)
	Москва
	@else
	{{ $city }}
	@endif
</x-layout>


<!DOCTYPE html>
<html lang="ru">
<head>
    <title>Дата</title>
    <meta charset="UTF-8">
</head>
<body>
    <?php
    $year = isset($year) ? $year : date('Y');
    $month = isset($month) ? $month : date('m');
    $day = isset($day) ? $day : date('d');
    ?>

    <h1>Информация о дате</h1>
    
    <p>Год: <?php echo $year; ?></p>
    <p>Месяц: <?php echo $month; ?></p>
    <p>День: <?php echo $day; ?></p>
    
    @if(!isset($year) || !isset($month) || !isset($day))
        <p style="color: gray;">*Недостающие данные заменены текущими значениями</p>
    @endif
</body>
</html>