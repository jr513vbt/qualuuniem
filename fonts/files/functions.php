<?php

require_once 'Zebra_Image.php';


if (session_status() == PHP_SESSION_NONE){
    session_start();
}

define('BASE_URL', 'http://localhost/qualuuniem');
$conn = new mysqli('localhost','root','','qualuuniem');


function fake_products_generator(){

    $name = [ 
        ' Quả cầu tuyết love story ',
        'Quả cầu tuyết Chanel',
        'Quả cầu tuyết Love đế tím',
        'Quả cầu tuyết cặp đôi mùa đông'
     ];
     $desc = 'Lorem, ipsum dolor sit amet consectetur adipisicing elit. Illo dicta assumenda vel quod suscipit. Ullam sunt ipsam, culpa tempore fugiat rem quam natus explicabo minus eligendi aperiam expedita quas accusantium?';

     $photos = [];
     for ($i=10; $i < 72; $i++) { 
        $pic['thumb'] = 'uploads/'.$i. ".jpg";
        $pic['src'] = 'uploads/'.$i. ".jpg";
        $photos[] = $pic;
     }

     $categories = [3, 4, 5];

    for ($i=0; $i<20; $i++){
        shuffle($name);
        shuffle($photos);
        shuffle($categories);
        $pro['name'] = $name[1];
        $pro['buying_price'] = rand(1000,500000);
        $pro['price'] = rand(1000,500000);
        $pro['description'] = $desc;
        $pro['photos'] = json_encode($photos);
        $pro['categories'] = $categories[0];
        $pro['user_id'] = 1;
        db_insert('products', $pro);
    }

}

function get_product($id){
    $sql = "SELECT * FROM products WHERE id = $id ";
    global $conn;
    $data['pro'] = $conn->query($sql)->fetch_assoc();
    $data['cat'] = null;
    if ($data['pro'] != null){
        $cat_id = $data['pro']['category_id'];
        $sql = "SELECT * FROM categories WHERE id = $cat_id ";
        $data['cat'] = $conn->query($sql)->fetch_assoc();
    }

    return $data;
}

function get_product_photos($json){
    $img['src'] = "assets/no_image.jpg";
    $img['thumb'] = "assets/no_image.jpg";
    $photos[] = $img; 

    if ($json == null){
        return $photos;
    } 
    if(strlen($json) < 4){
        return $photos;
    }
    $_objects = json_decode($json);

    $objects = [];
    $i = 0;
    foreach ($_objects as $key => $value) {
        if ($i > 4){
            break;
        }
        $i++;
        $objects[] = $value; 
    }

    if (empty($objects)){
        return $photos;
    }

    return $objects;
}


function get_product_thumb($json){
    $img = "assets/no_image.jpg";
    if ($json == null){
        return $img;
    } 
    if(strlen($img) < 4){
        return $img;
    }
    $objects = json_decode($json);
    if (empty($objects)){
        return $img;
    }
    if(!isset($objects[0]->thumb)){
        return $img;
    }
    return $objects[0]->thumb;
}

function db_select($table, $condition = null){
    $sql = "SELECT * FROM $table ";
    if ($condition != null){
        $sql .= " WHERE $condition";
    }
    global $conn;
    $res = $conn->query($sql);
    $rows = [];
    while($row = $res->fetch_assoc()){
        $rows[] = $row;
    }
    return $rows;
}

function db_insert($table_name, $data){

    $sql = "INSERT INTO $table_name";
    
    $column_names = "(";
    $column_values = "(";
    
    $is_first = true;
    global $conn;

    foreach ($data as $key => $value) {

        if($is_first){
            $is_first = false;
        } else {
            $column_names .= ",";
            $column_values .= ",";
        }

        $column_names .= $key;
        $gettype = gettype($value);
        if($gettype == 'string'){
            $value = $conn->real_escape_string($value); 
            $column_values .= "'$value'";
        }else{
            $value = $conn->real_escape_string($value); 
            $column_values .= "'$value'";
        }
    } 
    $column_names .= ")";
    $column_values .= ")";
    $sql .= $column_names ." VALUES ". $column_values;

    
    if($conn->query($sql)){
        return true;
    }else {
        return false;
    }
}

function create_thumb($source, $target){
    $image = new Zebra_Image();
    $image->auto_handle_exif_orientation = true;
    $image->source_path = $source;
    $image->target_path = $target;
    $image->preserve_aspect_ratio = true;
    $image->enlarge_smaller_images = true;
    $image->preserve_time = true;

    $image->jpeg_quality =200;

    $width = 500;
    $heigt = 1000;

    if(!$image->resize($width, $heigt, ZEBRA_IMAGE_CROP_CENTER)) {
        return $image->source_path;
    } else {
        return $image->target_path;
    }

}

function upload_images($files) {

    ini_set('memory_limit', '512M');
    if ($files == null || empty($files)){
        return[];
    }
    $uploaded_images = array();
    foreach ($files as $file) {

        if (
            isset($file['name']) &&
            isset($file['type']) &&
            isset($file['tmp_name']) &&
            isset($file['error']) &&
            isset($file['size']) 
        ) {

            $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
            $file_name = time() . "-" .rand(100000,1000000). "." . $ext;
            $destination = 'uploads/' . $file_name;
            $thumb_destination = 'uploads/thumb_' . $file_name;

            $res = move_uploaded_file($file['tmp_name'], $destination);
            if(!$res) {
                die("faield");
            }
            $thumb_destination = create_thumb($destination, $thumb_destination);
            $img['src'] = $destination;
            $img['thumb'] = $thumb_destination;
            $uploaded_images[] = $img;

        }

    }

    return $uploaded_images;
}


function url($path = "/" ){
    return BASE_URL . $path;
}

function protected_area(){
    if(!isset($_SESSION['user'])){
        alert('warning','Bạn cần đăng nhập.');
        header('Location: login.php');
        die();
    }
}

function logout(){
    if(isset($_SESSION['user'])){
       unset($_SESSION['user']);
    }
    alert('success','Đăng xuất thành công!.');
    header('Location: login.php');
    die();
}

function is_logged_in(){
    if(isset($_SESSION['user'])){
        return true;
    }else {
        return true;
    }
}

function alert($type, $message){
    $_SESSION['alert']['type'] = $type;
    $_SESSION['alert']['message'] = $message;
}

function login_user($email, $password) {
    
    global $conn;

    $sql = "SELECT * FROM users WHERE email = '{$email}'";
    $res = $conn->query($sql);
    if ($res->num_rows < 1) {
        return false;
    }

    $row = $res->fetch_assoc();

    if ( !password_verify($password, $row['password']) ) {
        return false;
    }

    $_SESSION['user'] = $row;

    return true;
}

function text_input($data){
    $name = (isset($data['name'])) ? $data['name'] : "";
    $attributes = (isset($data['attributes'])) ? $data['attributes'] : "";

    $value = "";
    $error = "";
    $error_text = "";
    if(isset($_SESSION['form'])){
        if(isset($_SESSION['form']['value'])){
            if(isset($_SESSION['form']['value'][$name])){
                $value = $_SESSION['form']['value'][$name];
            }
        }
    }

    if(isset($_SESSION['form'])){
        if(isset($_SESSION['form']['error'])){
            if(isset($_SESSION['form']['error'][$name])){
                $error = $_SESSION['form']['error'][$name];
                $error_text = '<div class="form-text text-danger"> '.$error.' </div>';
            }
        }
    }

    
    $label = (isset($data['label'])) ? $data['label'] : $name;
    $value = (isset($data['value'])) ? $data['value'] : $value;
    $error = (isset($data['error'])) ? $data['error'] : $error;


    return 
    '<label class="form-label text-capitalize" for="'.$name.'"> '.$label.' </label>
    <input name="'.$name.'" value="'.$value.'" class="form-control" type="text" id="'.$name.'" placeholder="'.$label.'" '.$attributes.' >'
    .$error_text;
}

function select_intput($data, $options){

    $name = (isset($data['name'])) ? $data['name'] : "";
    $attributes = (isset($data['attributes'])) ? $data['attributes'] : "";

    $value = "";
    $error = "";
    $error_text = "";
    if(isset($_SESSION['form'])){
        if(isset($_SESSION['form']['value'])){
            if(isset($_SESSION['form']['value'][$name])){
                $value = $_SESSION['form']['value'][$name];
            }
        }
    }

    if(isset($_SESSION['form'])){
        if(isset($_SESSION['form']['error'])){
            if(isset($_SESSION['form']['error'][$name])){
                $error = $_SESSION['form']['error'][$name];
                $error_text = '<div class="form-text text-danger"> '.$error.' </div>';
            }
        }
    }

    
    $label = (isset($data['label'])) ? $data['label'] : $name;
    $value = (isset($data['value'])) ? $data['value'] : $value;



    $select_options = "";
    foreach ($options as $key => $val) {
        $select = "";
        if ($key == $value) {
            $selected = "selected";
        }
        $select_options .= '<option value="' .$key. '">' .$val . '</option>';
    }

    $select_tag = '<select name="'.$name.'"  class="form-select" type="text" id="'.$name.'" placeholder="'.$name.'"  >
    '.$select_options.'
    </select>';

    
    return
    '<label class="form-label text-capitalize" for="'.$name.'"> '.$label.' </label>'
    .$select_tag
    .$error_text;
}

function product_item_ui_1($pro){

    $str = <<<EOF

    

    EOF;
    return $str;

}