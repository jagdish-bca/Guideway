<?php
session_start();

// Database connection
$con = mysqli_connect('localhost', 'root', '', 'guideway');
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

/**
 * Execute a prepared statement and redirect back to admin.php
 */
function execute_query($con, $sql, $types = '', $params = []) {
    $stmt = mysqli_prepare($con, $sql);
    if ($stmt === false) die(mysqli_error($con));

    if (!empty($params)) {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }

    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header('Location: admin.php');
    exit();
}

/* ====================== CUSTOMER OPERATIONS ====================== */

if (isset($_POST['in-submit-c'])) {
    $id    = $_POST['id']    ?? '';
    $fname = $_POST['fname'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $city  = $_POST['city']  ?? '';

    if ($id && $fname && $email && $phone && $city) {
        if (preg_match('/^\d{10}$/', $phone)) {
            execute_query(
                $con,
                "INSERT INTO customer (id, fname, email, phone, city) VALUES (?, ?, ?, ?, ?)",
                "issss",
                [$id, $fname, $email, $phone, $city]
            );
        } else {
            die("Error: Customer phone must be exactly 10 digits.");
        }
    }
}

if (isset($_POST['de-submit-c'])) {
    $id    = $_POST['id']    ?? '';
    $fname = $_POST['fname'] ?? '';
    if ($id && $fname) {
        execute_query(
            $con,
            "DELETE FROM customer WHERE id = ? AND fname = ?",
            "is",
            [$id, $fname]
        );
    }
}

/* ====================== GUIDE OPERATIONS ====================== */

if (isset($_POST['in-submit-g'])) {
    $gid             = $_POST['gid']             ?? '';
    $gname           = $_POST['gname']           ?? '';
    $gemail          = $_POST['gemail']          ?? '';
    $gphone          = $_POST['gphone']          ?? '';
    $gcity           = $_POST['gcity']           ?? '';
    $gpickup_city    = $_POST['gpickup_city']    ?? '';
    $destination_id  = !empty($_POST['destination_id'])  ? (int)$_POST['destination_id']  : null;
    $price           = !empty($_POST['price'])           ? (float)$_POST['price']          : null;
    $specialization  = $_POST['specialization']  ?? '';
    $languages       = $_POST['languages']       ?? '';
    $tourists_guided = !empty($_POST['tourists_guided']) ? (int)$_POST['tourists_guided']  : null;
    $bio             = $_POST['bio']             ?? '';

    if ($gid && $gname && $gemail && $gphone && $gcity) {
        if (preg_match('/^\d{10}$/', $gphone)) {
            execute_query(
                $con,
                "INSERT INTO guide 
                    (gid, gname, gemail, gphone, gcity, gpickup_city,
                    destination_id, price, specialization, languages, tourists_guided, bio)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
                "isssssidssis",
                [
                    $gid, $gname, $gemail, $gphone, $gcity, $gpickup_city,
                    $destination_id, $price, $specialization, $languages, $tourists_guided, $bio
                ]
            );
        } else {
            die("Error: Guide phone must be exactly 10 digits.");
        }
    }
}

if (isset($_POST['de-submit-g'])) {
    $gid   = $_POST['gid']   ?? '';
    $gname = $_POST['gname'] ?? '';
    if ($gid && $gname) {
        execute_query(
            $con,
            "DELETE FROM guide WHERE gid = ? AND gname = ?",
            "is",
            [$gid, $gname]
        );
    }
}

// UPDATE guide pickup city (inline edit from table)
if (isset($_POST['update-pickup-g'])) {
    $gid          = $_POST['gid']          ?? '';
    $gpickup_city = $_POST['gpickup_city'] ?? '';
    if ($gid) {
        execute_query(
            $con,
            "UPDATE guide SET gpickup_city = ? WHERE gid = ?",
            "si",
            [$gpickup_city, $gid]
        );
    }
}

/* ====================== HOTEL OPERATIONS ====================== */

if (isset($_POST['ins-submit-h'])) {
    $hid            = $_POST['hid']            ?? '';
    $hname          = $_POST['hname']          ?? '';
    $hphone         = $_POST['hphone']         ?? '';
    $hcity          = $_POST['hcity']          ?? '';
    $hpickup_city   = $_POST['hpickup_city']   ?? '';
    $destination_id = !empty($_POST['destination_id']) ? (int)$_POST['destination_id']  : null;
    $rating         = !empty($_POST['rating'])         ? (int)$_POST['rating']           : null;
    $price          = !empty($_POST['price'])          ? (float)$_POST['price']          : null;
    $room_types     = $_POST['room_types']     ?? '';
    $facilities     = $_POST['facilities']     ?? '';
    $hdescription   = $_POST['hdescription']   ?? '';
    $address        = $_POST['address']        ?? '';

    if ($hid && $hname && $hphone && $hcity) {
        if (preg_match('/^\d{10}$/', $hphone)) {
            execute_query(
                $con,
                "INSERT INTO hotels
                    (hid, hname, hphone, hcity, hpickup_city,
                    destination_id, rating, price, room_types, facilities, description, address)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
                "issssiidssss",
                [
                    $hid, $hname, $hphone, $hcity, $hpickup_city,
                    $destination_id, $rating, $price,
                    $room_types, $facilities, $hdescription, $address
                ]
            );
        } else {
            die("Error: Hotel phone must be exactly 10 digits.");
        }
    }
}

if (isset($_POST['de-submit-h'])) {
    $hid   = $_POST['hid']   ?? '';
    $hname = $_POST['hname'] ?? '';
    if ($hid && $hname) {
        execute_query(
            $con,
            "DELETE FROM hotels WHERE hid = ? AND hname = ?",
            "is",
            [$hid, $hname]
        );
    }
}

// UPDATE hotel pickup city (inline edit from table)
if (isset($_POST['update-pickup-h'])) {
    $hid          = $_POST['hid']          ?? '';
    $hpickup_city = $_POST['hpickup_city'] ?? '';
    if ($hid) {
        execute_query(
            $con,
            "UPDATE hotels SET hpickup_city = ? WHERE hid = ?",
            "si",
            [$hpickup_city, $hid]
        );
    }
}

/* ====================== PLACE OPERATIONS ====================== */

if (isset($_POST['ins-submit-p'])) {
    $pid   = $_POST['pid']   ?? '';
    $pname = $_POST['pname'] ?? '';
    $pcity = $_POST['pcity'] ?? '';

    if ($pid && $pname && $pcity) {
        execute_query(
            $con,
            "INSERT INTO places (pid, pname, pcity) VALUES (?, ?, ?)",
            "iss",
            [$pid, $pname, $pcity]
        );
    }
}

if (isset($_POST['de-submit-p'])) {
    $pid   = $_POST['pid']   ?? '';
    $pname = $_POST['pname'] ?? '';
    if ($pid && $pname) {
        execute_query(
            $con,
            "DELETE FROM places WHERE pid = ? AND pname = ?",
            "is",
            [$pid, $pname]
        );
    }
}

/* ====================== ADD PLACE DETAILS ====================== */

if (isset($_POST['add_pd'])) {
    $pname        = $_POST['pname']        ?? '';
    $pdescription = $_POST['pdescription'] ?? '';
    $pi_main      = $_POST['pi_main']      ?? '';
    $pi1          = $_POST['pi1']          ?? '';
    $pi1_name     = $_POST['pi1_name']     ?? '';
    $pi2          = $_POST['pi2']          ?? '';
    $pi2_name     = $_POST['pi2_name']     ?? '';
    $pi3          = $_POST['pi3']          ?? '';
    $pi3_name     = $_POST['pi3_name']     ?? '';

    if ($pname && $pdescription && $pi_main && $pi1 && $pi2 && $pi3) {
        execute_query(
            $con,
            "INSERT INTO information
                (pname, pdescription, pi_main, pi1, pi1_name, pi2, pi2_name, pi3, pi3_name)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)",
            "sssssssss",
            [$pname, $pdescription, $pi_main, $pi1, $pi1_name, $pi2, $pi2_name, $pi3, $pi3_name]
        );
    }
}

/* ====================== USER REQUEST DELETE ====================== */

if (isset($_POST['de-submit-ur'])) {
    $id = $_POST['id'] ?? '';
    if ($id) {
        execute_query(
            $con,
            "DELETE FROM user_requests WHERE id = ?",
            "i",
            [$id]
        );
    }
}
?>