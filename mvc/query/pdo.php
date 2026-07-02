<?php
function pdo_get_connection() // Kết nối database
{
    $servername = "localhost";
    $username = "root";
    $password = "";

    try {
        $conn = new PDO("mysql:host=$servername;dbname=duan1", $username, $password); // Tạo kết nối PDO để truy cập database
        // set the PDO error mode to exception ,
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);//setattribute để thiết lập chế độ lỗi của PDO thành ERRMODE_EXCEPTION, nghĩa là khi có lỗi xảy ra, PDO sẽ ném ra một ngoại lệ (exception) thay vì chỉ trả về false hoặc một giá trị lỗi khác. Điều này giúp cho việc xử lý lỗi trở nên dễ dàng hơn, vì bạn có thể sử dụng try-catch để bắt và xử lý các lỗi một cách hiệu quả.
        return $conn;
    } catch (PDOException $e) {
        echo "Lỗi kết nối: " . $e->getMessage();
    }
}

// Thực thi câu lệnh sql thao tác dữ liệu (INSERT, UPDATE, DELETE)
//sql
//sql,...,id
//"insert into loai(ten_loai) values(?)"."laptop"
//"update loai set ten_loai=? where ma_loai=?", "Laptop" , "1"
//"delete from loai where ma_loai=?", "1"

function pdo_execute($sql)
{
    $sql_args = array_slice(func_get_args(), 1); // func_get_args() để lấy tất cả các tham số được truyền vào hàm, sau đó array_slice để loại bỏ phần tử đầu tiên (câu lệnh SQL) và giữ lại các tham số còn lại trong mảng $sql_args
    try {
        $conn = pdo_get_connection();
        $stmt = $conn->prepare($sql);
        $stmt->execute($sql_args);
    } catch (PDOException $e) {
        throw $e;
    } finally {
        unset($conn);
    }
}

/**
 * Thực thi câu lệnh sql truy vấn dữ liệu (SELECT)
 * @param string $sql câu lệnh sql
 * @param array $args mảng giá trị cung cấp cho các tham số của $sql
 * @return array mảng các bản ghi
 * @throws PDOException lỗi thực thi câu lệnh
 */
function pdo_query($sql)
{
    $sql_args = array_slice(func_get_args(), 1); // func_get_args() để lấy tất cả các tham số được truyền vào hàm, sau đó array_slice để loại bỏ phần tử đầu tiên (câu lệnh SQL) và giữ lại các tham số còn lại trong mảng $sql_args
    try {
        $conn = pdo_get_connection();
        $stmt = $conn->prepare($sql);
        $stmt->execute($sql_args);
        $rows = $stmt->fetchAll();
        return $rows;
    } catch (PDOException $e) {
        throw $e;
    } finally {
        unset($conn);
    }
}

/**
 * Thực thi câu lệnh sql truy vấn dữ liệu (SELECT)
 * @param string $sql câu lệnh sql
 * @param array $args mảng giá trị cung cấp cho các tham số của $sql
 * @return array mảng các bản ghi
 * @throws PDOException lỗi thực thi câu lệnh
 */
function pdo_query_one($sql)
{
    $sql_args = array_slice(func_get_args(), 1);
    try {
        $conn = pdo_get_connection();
        $stmt = $conn->prepare($sql);
        $stmt->execute($sql_args);
        $rows = $stmt->fetch(PDO::FETCH_ASSOC);
        return $rows;
    } catch (PDOException $e) {
        throw $e;
    } finally {
        unset($conn);
    }
}


/**
 * Thực thi câu lệnh sql truy vấn 1 giá trị
 * @param string $sql câu lệnh sql
 * @param array $args mảng giá trị cung cấp cho các tham số của $sql 
 * @return giá trị 
 * @throws PDOException lỗi thực thi câu lệnh
 */
function pdo_query_value($sql)
{
    $sql_args = array_slice(func_get_args(), 1);
    try {
        $conn = pdo_get_connection();
        $stmt = $conn->prepare($sql);
        $stmt->execute($sql_args);
        $rows = $stmt->fetch(PDO::FETCH_ASSOC);
        return array_values($rows)[0];
    } catch (PDOException $e) {
        throw $e;
    } finally {
        unset($conn);
    }
}
