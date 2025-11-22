//انشاء مصفوفه
$array = array(1, 2, 3);

echo "<pre>";

//اضافه عناصر
array_push($array, 4);
array_unshift($array, 0);

echo "<pre>";
    //ازاله عناصر
    array_pop($array);//ازاله من اخر عناصر
    echo "<pre>";
      array_shift($array);//ازاله اول عناصر
      echo "<pre>";
      //ازاله عنصر محدد حسب المفتاح
      unset($array[1]); 

      echo "<pre>";
        //البحث داخل المصفوفة
        $index = array_search(2, $array); // البحث عن قيمة وإرجاع المفتاح
$exists = in_array(3, $array); // التحقق من وجود قيمة

echo "<pre>";
    //فرز المصفوفه
    sort($array); // ترتيب تصاعدي
rsort($array); // ترتيب تنازلي
asort($array); // ترتيب مع الاحتفاظ بالمفاتيح
ksort($array); // ترتيب حسب المفاتيح

echo "<pre>";
    //التلاعب بالمصفوفات
    $reversed = array_reverse($array); // قلب ترتيب العناصر
$unique = array_unique($array); // إزالة العناصر المكررة
$imploded = implode(",", $array); // تحويل المصفوفة إلى نص
$exploded = explode(",", "1,2,3"); // تحويل النص إلى مصفوفة


