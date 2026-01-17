<?php
include "config.php";

$equipment_id = intval($_GET['id'] ?? 0);
$from = $_GET['from'] ?? '';
$to   = $_GET['to'] ?? '';
$qty  = intval($_GET['qty'] ?? 1);

if(!$equipment_id || !$from || !$to){
    echo "<span style='color:red'>Select dates</span>";
    exit;
}

/* Get stock */
$q = mysqli_query($conn, "SELECT stock FROM equipments WHERE id=$equipment_id");
$eq = mysqli_fetch_assoc($q);
$stock = (int)($eq['stock'] ?? 0);

/* Function to get first available date */
function getFirstAvailableDate($conn, $equipment_id, $qty, $start, $stock){
    $date = $start;

    for($i = 0; $i < 60; $i++){
        $q = mysqli_query($conn, "
            SELECT IFNULL(SUM(quantity),0) AS booked
            FROM bookings
            WHERE e_id = $equipment_id
            AND status IN ('confirmed','active')
            AND '$date' BETWEEN booking_from AND booking_to
        ");

        $b = mysqli_fetch_assoc($q);
        $booked = (int)($b['booked'] ?? 0);
        $available = max(0, $stock - $booked);

        if($available >= $qty){
            return [
                'date'      => $date,
                'available' => $available
            ];
        }

        $date = date("Y-m-d", strtotime("$date +1 day"));
    }

    return null; // no date found
}


/* Find earliest date where requested qty is available */
/* qty > total stock */
if($qty > $stock){
    echo "<span style='color:red'>
        Only $stock units available
    </span>";
    exit;
}

$result = getFirstAvailableDate($conn, $equipment_id, $qty, $from, $stock);

/* availability on selected date */
if($result && $result['date'] === $from){
    echo "<span style='color:green'>
        {$result['available']} units available
    </span>";
}
/* not enough now → show next available date */
elseif($result){
    echo "<span style='color:red'>
        Not enough units available on selected date
    </span><br>";

    echo "<span style='color:green'>
        $qty units available from {$result['date']}
    </span>";

    echo "<script>
        document.getElementById('booking_from').min = '{$result['date']}';
        document.getElementById('booking_from').value = '{$result['date']}';
        document.getElementById('booking_to').min = '{$result['date']}';
    </script>";
}
/* else → show nothing (silently blocked) */


