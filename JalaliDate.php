class JalaliDate
{
  //////////////////////////////DATE CONVERT
  public static function convertDateJG($strDate, $strFlags = '')      //jalali to georgian
  {
    //SOURCE FORMAT samples:
    //	yyyy/mm/dd
    //	yy/m/d
    //	tttt/mm/d hh:mm:ss
    //TARGET FORMAT is yyyy-mm-dd [time]
    // yyyy-mm-dd          or          yyyy-mm-dd hh:mm:ss
    if (trim($strDate) == '' or self::strpos2($strDate, '/') == 0 or (self::strpos2($strDate, '-') == 0) or (strpos($strDate, '/') === false and strpos($strDate, '-') === false)) {
      $strRes = '';
    } else {
      //check if has time
      $strTime = trim($strDate);
      if (strpos($strTime, ' ') != 0 and strpos($strTime, ':') != 0) {
        $strDate = substr($strTime, 0, strpos($strTime, ' '));
        $strTime = substr($strTime, strpos($strTime, ' ') + 1);
      } else {
        $strTime = '';
      }
      list($y, $m, $d) = explode('/', $strDate);
      if ($d == '') list($y, $m, $d) = explode('-', $strDate);
      if ($d <> ''); {
        if (!(strpos($d, ' ') === FALSE))      //$y contains TIME string
        {
          $t = ' ' . trim(substr($d, strpos($d, ' ') + 1));
          $d = substr($d, 0, strpos($d, ' '));
        }
        if ($y != 0 and $m != 0 and $d != 0) {
          if ($y < 1300) $y += 1300;
          list($y, $m, $d) = self::mds_to_gregorian($y, $m, $d);
        }
        if ($t = "00:00:00") $t = '';
        $strRes = "$y-$m-$d$t";
      }
      //add ZERO for each digit
      if (strpos($strFlags, 'z') !== false) {
        //remove time
        $intTemp = strrpos($strRes, ' ');
        if ($intTemp !== false) {
          $strResTime = substr($strRes, $intTemp);
          $strResTemp = substr($strRes, 0, $intTemp);
        }
        $strResTempS = explode('-', $strRes);
        if (self::val($strResTempS[1] < 10)) $strResTempS[1] = '0' . $strResTempS[1];
        if (self::val($strResTempS[2] < 10)) $strResTempS[2] = '0' . $strResTempS[2];
        $strRes = join('-', $strResTempS) . $strResTime;
      }
      if ($strTime != '') $strRes = $strRes . ' ' . $strTime;
    }
    return $strRes;
  }

  public static function convertDateGJ($strDate, $strFlags = '')      //may be "//"  or "--" or empty
  {
    //$strFlags:    r=removeTime    z=addZeroForOneDigitDayOrMonth(retuen 1391/05/17 instead of 1391/5/17)     w=show weekday
    //old (is compatible)     1=removeTime  0=doNotRemoveTime
    $strDate = str_replace('-', '/', $strDate);
    if (trim($strDate) == '' or self::strpos2($strDate, '/') == 0 or self::strpos2($strDate, '-') == 0 or (strpos($strDate, '/') === false and strpos($strDate, '-') === false)) {
      $strRes = '';
    } else {
      //check if has time
      $strTime = trim($strDate);
      if (strpos($strTime, ' ') != 0 and strpos($strTime, ':') != 0) {
        $strDate = substr($strTime, 0, strpos($strTime, ' '));
        $strTime = substr($strTime, strpos($strTime, ' ') + 1);
        if (strlen($strTime) == 8) $strTime = substr($strTime, 0, 5);
      } else {
        $strTime = '';
      }
      list($y, $m, $d) = explode('/', $strDate);
      if ($d == '') list($y, $m, $d) = explode('-', $strDate);
      if ($d == '') list($y, $m, $d) = explode('\\', $strDate);
      if ($d <> ''); {
        if (!(strpos($d, ' ') === FALSE))      //$y contains TIME string
        {
          $t = ' ' . trim(substr($d, strpos($d, ' ') + 1));
          $d = substr($d, 0, strpos($d, ' '));
        }
        if ($y != 0 and $m != 0 and $d != 0) {
          if ($y < 1900) $y += 1900;
          list($y, $m, $d) = self::gregorian_to_mds($y, $m, $d);
        }
        if ($t = "00:00:00") $t = '';
        $strRes = "$y/$m/$d$t";
      }
      if ($strTime != '') $strRes = $strRes . ' ' . $strTime;
    }
    if (trim($strRes) == '0000/00/00 00:00' or trim($strRes) == '0000/00/00') $strRes = '';

    //_del: if ($doRemoveTime==1)
    //remove TIME
    if (strpos($strFlags, 'r') !== false or $strFlags == 1)              //remove time
    {
      $intTemp = strrpos($strRes, ' ');
      if (!($intTemp === false)) {
        $strRes = substr($strRes, 0, $intTemp);
      }
    }

    //add ZERO for each digit
    if (strpos($strFlags, 'z') !== false) {
      //remove time
      $intTemp = strrpos($strRes, ' ');
      if ($intTemp !== false) {
        $strResTime = substr($strRes, $intTemp);
        $strResTemp = substr($strRes, 0, $intTemp);
      }
      $strResTempS = explode('/', $strRes);
      if (self::val($strResTempS[1] < 10)) $strResTempS[1] = '0' . $strResTempS[1];
      if (self::val($strResTempS[2] < 10)) $strResTempS[2] = '0' . $strResTempS[2];
      $strRes = join('/', $strResTempS) . $strResTime;
    }

    if (str_contains($strFlags, 'w')) {
      $strWeekDayS = explode(',', 'یکشنبه,دوشنبه,سه شنبه,چهارشنبه,پنجشنبه,جمعه,شنبه');
      $strRes = $strWeekDayS[date('w', strtotime($strDate))] . ' ' . $strRes;
    }
    return $strRes;
  }

  /*
  Created by : Jalali
  modified by : Mohammad Dayyan
  1387/5/15
  */

  private static function mds_date($format, $when = "now", $persianNumber = 0)
  {
    ///chosse your timezone
    $TZhours = 0;
    $TZminute = 0;
    $need = "";
    $result1 = "";
    $result = "";
    if ($when == "now") {
      $year = date("Y");
      $month = date("m");
      $day = date("d");
      list($Dyear, $Dmonth, $Dday) = self::gregorian_to_mds($year, $month, $day);
      $when = mktime(date("H") + $TZhours, date("i") + $TZminute, date("s"), date("m"), date("d"), date("Y"));
    } else {
      //$when=0;
      $when += $TZhours * 3600 + $TZminute * 60;
      $date = date("Y-m-d", $when);
      list($year, $month, $day) = preg_split('/-/', $date);

      list($Dyear, $Dmonth, $Dday) = self::gregorian_to_mds($year, $month, $day);
    }

    $need = $when;
    $year = date("Y", $need);
    $month = date("m", $need);
    $day = date("d", $need);
    $i = 0;
    $subtype = "";
    $subtypetemp = "";
    list($Dyear, $Dmonth, $Dday) = self::gregorian_to_mds($year, $month, $day);
    while ($i < strlen($format)) {
      $subtype = substr($format, $i, 1);
      if ($subtypetemp == "\\") {
        $result .= $subtype;
        $i++;
        continue;
      }

      switch ($subtype) {

        case "A":
          $result1 = date("a", $need);
          if ($result1 == "pm") $result .= "عصر";
          else $result .= "صبح";
          break;

        case "a":
          $result1 = date("a", $need);
          if ($result1 == "pm") $result .= "&#1576;&#46;&#1592;";
          else $result .= "&#1602;&#46;&#1592;";
          break;
        case "d":
          if ($Dday < 10) $result1 = "0" . $Dday;
          else   $result1 = $Dday;
          if ($persianNumber == 1) $result .= ''; //Convertnumber2farsi($result1);
          else $result .= $result1;
          break;
        case "D":
          $result1 = date("D", $need);
          if ($result1 == "Thu") $result1 = "&#1662;";
          else if ($result1 == "Sat") $result1 = "&#1588;";
          else if ($result1 == "Sun") $result1 = "&#1609;";
          else if ($result1 == "Mon") $result1 = "&#1583;";
          else if ($result1 == "Tue") $result1 = "&#1587;";
          else if ($result1 == "Wed") $result1 = "&#1670;";
          else if ($result1 == "Thu") $result1 = "&#1662;";
          else if ($result1 == "Fri") $result1 = "&#1580;";
          $result .= $result1;
          break;
        case "F":
          $result .= self::monthname($Dmonth);
          break;
        case "g":
          $result1 = date("g", $need);
          if ($persianNumber == 1) $result .= ''; //Convertnumber2farsi($result1);
          else $result .= $result1;
          break;
        case "G":
          $result1 = date("G", $need);
          if ($persianNumber == 1) $result .= ''; //Convertnumber2farsi($result1);
          else $result .= $result1;
          break;
        case "h":
          $result1 = date("h", $need);
          if ($persianNumber == 1) $result .= ''; //Convertnumber2farsi($result1);
          else $result .= $result1;
          break;
        case "H":
          $result1 = date("H", $need);
          if ($persianNumber == 1) $result .= ''; //Convertnumber2farsi($result1);
          else $result .= $result1;
          break;
        case "i":
          $result1 = date("i", $need);
          if ($persianNumber == 1) $result .= ''; //Convertnumber2farsi($result1);
          else $result .= $result1;
          break;
        case "j":
          $result1 = $Dday;
          if ($persianNumber == 1) $result .= ''; //Convertnumber2farsi($result1);
          else $result .= $result1;
          break;
        case "l":
          $result1 = date("l", $need);
          if ($result1 == "Saturday") $result1 = "شنبه";
          else if ($result1 == "Sunday") $result1 = "یکشنبه";
          else if ($result1 == "Monday") $result1 = "دوشنبه";
          else if ($result1 == "Tuesday") $result1 = "سه شنبه";
          else if ($result1 == "Wednesday") $result1 = "چهار شنبه";
          else if ($result1 == "Thursday") $result1 = "پنج شنبه";
          else if ($result1 == "Friday") $result1 = "جمعه";
          $result .= $result1;
          break;
        case "m":
          if ($Dmonth < 10) $result1 = "0" . $Dmonth;
          else  $result1 = $Dmonth;
          if ($persianNumber == 1) $result .= ''; //Convertnumber2farsi($result1);
          else $result .= $result1;
          break;
        case "M":
          $result .= self::short_monthname($Dmonth);
          break;
        case "n":
          $result1 = $Dmonth;
          if ($persianNumber == 1) $result .= ''; //Convertnumber2farsi($result1);
          else $result .= $result1;
          break;
        case "s":
          $result1 = date("s", $need);
          if ($persianNumber == 1) $result .= ''; //Convertnumber2farsi($result1);
          else $result .= $result1;
          break;
        case "S":
          $result .= "&#1575;&#1605;";
          break;
        case "t":
          $result .= self::lastday($month, $day, $year);
          break;
        case "w":
          $result1 = date("w", $need);
          if ($persianNumber == 1) $result .= ''; //Convertnumber2farsi($result1);
          else $result .= $result1;
          break;
        case "y":
          $result1 = substr($Dyear, 2, 4);
          if ($persianNumber == 1) $result .= ''; //Convertnumber2farsi($result1);
          else $result .= $result1;
          break;
        case "Y":
          $result1 = $Dyear;
          if ($persianNumber == 1) $result .= ''; //Convertnumber2farsi($result1);
          else $result .= $result1;
          break;
        case "U":
          $result .= mktime();
          break;
        case "Z":
          $result .= self::days_of_year($Dmonth, $Dday, $Dyear);
          break;
        case "L":
          list($tmp_year, $tmp_month, $tmp_day) = self::mds_to_gregorian(1384, 12, 1);
          //echo $tmp_day;
          /*if(lastday($tmp_month,$tmp_day,$tmp_year)=="31")
            $result.="1";
          else
            $result.="0";
            */
          break;
        default:
          $result .= $subtype;
      }
      $subtypetemp = substr($format, $i, 1);
      $i++;
    }
    return $result;
  }

  private static function make_time($hour = "", $minute = "", $second = "", $Dmonth = "", $Dday = "", $Dyear = "")
  {
    if (!$hour && !$minute && !$second && !$Dmonth && !$Dmonth && !$Dday && !$Dyear)
      return mktime();
    if ($Dmonth > 11) die("Incorrect month number");
    list($year, $month, $day) = self::mds_to_gregorian($Dyear, $Dmonth, $Dday);
    $i = mktime($hour, $minute, $second, $month, $day, $year);
    return $i;
  }

  ///Find num of Day Begining Of Month ( 0 for Sat & 6 for Sun)
  private static function mstart($month, $day, $year)
  {
    list($Dyear, $Dmonth, $Dday) = self::gregorian_to_mds($year, $month, $day);
    list($year, $month, $day) = self::mds_to_gregorian($Dyear, $Dmonth, "1");
    $timestamp = mktime(0, 0, 0, $month, $day, $year);
    return date("w", $timestamp);
  }

  //Find Number Of Days In This Month
  private static function lastday($month, $day, $year)
  {
    $Dday2 = "";
    $jdate2 = "";
    $lastdayen = date("d", mktime(0, 0, 0, $month + 1, 0, $year));
    list($Dyear, $Dmonth, $Dday) = self::gregorian_to_mds($year, $month, $day);
    $lastdatep = $Dday;
    $Dday = $Dday2;
    while ($Dday2 != "1") {
      if ($day < $lastdayen) {
        $day++;
        list($Dyear, $Dmonth, $Dday2) = self::gregorian_to_mds($year, $month, $day);
        if ($jdate2 == "1") break;
        if ($jdate2 != "1") $lastdatep++;
      } else {
        $day = 0;
        $month++;
        if ($month == 13) {
          $month = "1";
          $year++;
        }
      }
    }
    return $lastdatep - 1;
  }

  //Find days in this year untile now
  private static function days_of_year($Dmonth, $Dday, $Dyear)
  {
    $year = "";
    $month = "";
    $year = "";
    $result = "";
    if ($Dmonth == "01")
      return $Dday;
    for ($i = 1; $i < $Dmonth || $i == 12; $i++) {
      list($year, $month, $day) = self::mds_to_gregorian($Dyear, $i, "1");
      $result += self::lastday($month, $day, $year);
    }
    return $result + $Dday;
  }

  //translate number of month to name of month
  private static function monthname($month)
  {
    $strMonthNames = explode(',', 'فروردین,اردیبهشت,خـرداد,تیـــر,مـرداد,شهریور,مهــر,آبـان,آذر,دی,بهـمن,اسـفند');
    return $strMonthNames[self::val($month) - 1];
  }

  private static function short_monthname($month)
  {

    if ($month == "01") return "&#1601;&#1585;&#1608;";

    if ($month == "02") return "&#1575;&#1585;&#1583;";

    if ($month == "03") return "&#1582;&#1585;&#1583;";

    if ($month == "04") return  "&#1578;&#1610;&#1585;";

    if ($month == "05") return "&#1605;&#1585;&#1583;";

    if ($month == "06") return "&#1588;&#1607;&#1585;";

    if ($month == "07") return "&#1605;&#1607;&#1585;";

    if ($month == "08") return "&#1570;&#1576;&#1575;";

    if ($month == "09") return "&#1570;&#1584;&#1585;";

    if ($month == "10") return "&#1583;&#1610;";

    if ($month == "11") return "&#1576;&#1607;&#1605;";

    if ($month == "12") return "&#1575;&#1587;&#1601; ";
  }

  private static function is_kabise($year)
  {
    if ($year % 4 == 0 && $year % 100 != 0)
      return true;
    return false;
  }

  private static function mcheckdate($month, $day, $year)
  {
    $m_days_in_month = array(31, 31, 31, 31, 31, 31, 30, 30, 30, 30, 30, 29);
    if ($month <= 12 && $month > 0) {
      if ($m_days_in_month[$month - 1] >= $day &&   $day > 0)
        return 1;
      if (self::is_kabise($year))
        //echo "Asdsd";
        if (self::is_kabise($year) && $m_days_in_month[$month - 1] == 31)
          return 1;
    }

    return 0;
  }

  private static function mtime()
  {
    return mktime();
  }

  private static function mgetdate($timestamp = "")
  {
    if ($timestamp == "")
      $timestamp = mktime();

    return array(
      0 => $timestamp,
      "seconds" => self::mds_date("s", $timestamp),
      "minutes" => self::mds_date("i", $timestamp),
      "hours" => self::mds_date("G", $timestamp),
      "mday" => self::mds_date("j", $timestamp),
      "wday" => self::mds_date("w", $timestamp),
      "mon" => self::mds_date("n", $timestamp),
      "year" => self::mds_date("Y", $timestamp),
      "yday" => self::days_of_year(self::mds_date("m", $timestamp), self::mds_date("d", $timestamp), self::mds_date("Y", $timestamp)),
      "weekday" => self::mds_date("l", $timestamp),
      "month" => self::mds_date("F", $timestamp),
    );
  }

  private static function div($a, $b)
  {
    return (int) ($a / $b);
  }

  private static function gregorian_to_mds($g_y, $g_m, $g_d)
  {
    $g_days_in_month = array(31, 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31);
    $m_days_in_month = array(31, 31, 31, 31, 31, 31, 30, 30, 30, 30, 30, 29);

    $gy = $g_y - 1600;
    $gm = $g_m - 1;
    $gd = $g_d - 1;

    $g_day_no = 365 * $gy + self::div($gy + 3, 4) - self::div($gy + 99, 100) + self::div($gy + 399, 400);

    for ($i = 0; $i < $gm; ++$i)
      $g_day_no += $g_days_in_month[$i];
    if ($gm > 1 && (($gy % 4 == 0 && $gy % 100 != 0) || ($gy % 400 == 0)))
      /* leap and after Feb */
      $g_day_no++;
    $g_day_no += $gd;

    $m_day_no = $g_day_no - 79;

    $j_np = self::div($m_day_no, 12053); /* 12053 = 365*33 + 32/4 */
    $m_day_no = $m_day_no % 12053;

    $jy = 979 + 33 * $j_np + 4 * self::div($m_day_no, 1461); /* 1461 = 365*4 + 4/4 */

    $m_day_no %= 1461;

    if ($m_day_no >= 366) {
      $jy += self::div($m_day_no - 1, 365);
      $m_day_no = ($m_day_no - 1) % 365;
    }

    for ($i = 0; $i < 11 && $m_day_no >= $m_days_in_month[$i]; ++$i)
      $m_day_no -= $m_days_in_month[$i];
    $jm = $i + 1;
    $jd = $m_day_no + 1;

    return array($jy, $jm, $jd);
  }

  private static function mds_to_gregorian($m_y, $j_m, $m_d)
  {
    $g_days_in_month = array(31, 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31);
    $m_days_in_month = array(31, 31, 31, 31, 31, 31, 30, 30, 30, 30, 30, 29);



    $jy = $m_y - 979;
    $jm = $j_m - 1;
    $jd = $m_d - 1;

    $m_day_no = 365 * $jy + self::div($jy, 33) * 8 + self::div($jy % 33 + 3, 4);
    for ($i = 0; $i < $jm; ++$i)
      $m_day_no += $m_days_in_month[$i];

    $m_day_no += $jd;

    $g_day_no = $m_day_no + 79;

    $gy = 1600 + 400 * self::div($g_day_no, 146097); /* 146097 = 365*400 + 400/4 - 400/100 + 400/400 */
    $g_day_no = $g_day_no % 146097;

    $leap = true;
    if ($g_day_no >= 36525) /* 36525 = 365*100 + 100/4 */ {
      $g_day_no--;
      $gy += 100 * self::div($g_day_no,  36524); /* 36524 = 365*100 + 100/4 - 100/100 */
      $g_day_no = $g_day_no % 36524;

      if ($g_day_no >= 365)
        $g_day_no++;
      else
        $leap = false;
    }

    $gy += 4 * self::div($g_day_no, 1461); /* 1461 = 365*4 + 4/4 */
    $g_day_no %= 1461;

    if ($g_day_no >= 366) {
      $leap = false;

      $g_day_no--;
      $gy += self::div($g_day_no, 365);
      $g_day_no = $g_day_no % 365;
    }

    for ($i = 0; $g_day_no >= $g_days_in_month[$i] + ($i == 1 && $leap); $i++)
      $g_day_no -= $g_days_in_month[$i] + ($i == 1 && $leap);
    $gm = $i + 1;
    $gd = $g_day_no + 1;

    return array($gy, $gm, $gd);
  }

  private static function is_kabiseh2($intY)
  {
    if (self::convertDateJG($intY . '/12/30') == self::convertDateJG(($intY + 1) . '/1/1')) return false;
    else return true;
  }

  private static function getPersianLongDate($dteDate = '', $bolIncludeTime = false)
  {
    if ($dteDate == '') {
      $dteDate = self::getCurDateTime($bolIncludeTime);
    }
    $strJDateS = explode('/', self::convertDateGJ($dteDate));
    $strJMonth = explode(',', 'فروردین,اردیبهشت,خرداد,تیر,مرداد,شهریور,مهر,آبان,آذر,دی,بهمن,اسفند');
    $strWeekDayS = explode(',', 'یکشنبه,دوشنبه,سه شنبه,چهارشنبه,پنجشنبه,جمعه,شنبه');
    $intWeekDay = getdate(strtotime($dteDate));
    $intWeekDay = $intWeekDay['wday'];
    $strTDateS = explode(' ', $strJDateS[2]);
    if (count($strTDateS) > 1) {
      if (substr($strTDateS[1], 0, 1) == '0') $strTDateS[1] = substr($strTDateS[1], 1);
      $strTime = ' - ' . self::Convertnumber2farsi($strTDateS[1]);
    }
    return $strWeekDayS[$intWeekDay] . '&nbsp;' . self::Convertnumber2farsi($strTDateS[0]) . '&nbsp;' . $strJMonth[$strJDateS[1] - 1] . '&nbsp;' . Convertnumber2farsi($strJDateS[0]) . $strTime;
  }

  private static function getWeekDay($intWeekDayOrDate)
  {
    //0=sunday  6=saturday                  or                 date format like this: 2011-11-23 12:34:11
    if (!self::isNumeric($intWeekDayOrDate)) {
      $intWeekDayOrDate = getdate(strtotime($intWeekDayOrDate));
      $intWeekDayOrDate = $intWeekDayOrDate['wday'];              //0=sunday          
    }
    $strWeekDayS = explode(',', 'یکشنبه,دوشنبه,سه شنبه,چهارشنبه,پنجشنبه,جمعه,شنبه');
    return $strWeekDayS[$intWeekDayOrDate];
  }

  private static function jalaliDateCalc($strJalaliDate, $intNumberToAdd, $strMonthDayOrYear = 'd')
  {
    //add or subtract day or month or year from a jalali date
    //parameters:
    //  $strMonthDayOrYear: d=day    m=month      y=year
    //NOTE: this function also validate the result. for example jalaliDateCalc('1391/12/30',1,y) will result 1391/12/29
    //examples:                 jalaliDateCald('1391/6/31',1,'m')   =>    1391/7/30      (not 1391/7/31 or 1391/8/1)
    if (self::instr($strJalaliDate, ':') or !self::instr($strJalaliDate, '/')) echo 'Bad date format', 'Bad date format';
    $strJalaliDateS = explode('/', $strJalaliDate);          //       1392/2/25
    switch ($strMonthDayOrYear) {
      case 'd':
        $strRes = self::convertDateGJ(date('Y/m/d', strtotime(self::convertDateJG($strJalaliDate)) + $intNumberToAdd * 86400));           //86400sec = 1day      
        break;
      case 'm':
        $strJalaliDateS[0] += intval($intNumberToAdd / 12);         //add to year
        $strJalaliDateS[1] += ($intNumberToAdd % 12);             //add to month
        if ($strJalaliDateS[1] < 1) {
          $strJalaliDateS[1] = 12;
          $strJalaliDateS[0]--;
        } elseif ($strJalaliDateS[1] > 12) {
          $strJalaliDateS[1] = $strJalaliDateS[1] - 12;
          $strJalaliDateS[0]++;
        }
        //now check if date is VALID (means that not 1392/12/30 or 1392/7/31)
        //if not valid, subtract the DAY and validate again, and again until isDate()=>true
        $strJalaliDateS[2]++;
        do {
          $strJalaliDateS[2]--;
        } while (!self::isDate($strJalaliDateS[0] . '/' . $strJalaliDateS[1] . '/' . $strJalaliDateS[2]));
        $strRes = $strJalaliDateS[0] . '/' . $strJalaliDateS[1] . '/' . $strJalaliDateS[2];
        break;
      case 'y':
        $strJalaliDateS[0] += $intNumberToAdd;         //add to year
        //now check if date is VALID (means that not 1392/12/30 or 1392/7/31)
        //if not valid, subtract the DAY and validate again, and again until isDate()=>true
        $strJalaliDateS[2]++;
        do {
          $strJalaliDateS[2]--;
        } while (!self::isDate($strJalaliDateS[0] . '/' . $strJalaliDateS[1] . '/' . $strJalaliDateS[2]));
        $strRes = $strJalaliDateS[0] . '/' . $strJalaliDateS[1] . '/' . $strJalaliDateS[2];
        break;
    }
    return $strRes;
  }

  private static function checkHoliday($dteDate, &$strDesc)
  {
    return false;
  }



  private static function strpos2($strText, $strString)
  {
    if (strpos($strText, $strString) === false) {
      return -1;
    } else {
      return strpos($strText, $strString);
    }
  }

  private static function val($strText)
  {
    //convert strint to numeric value
    //NOTES:
    //  natural logarithm (E+ format), - + and DOT signs will be check
    $strText = trim($strText);
    $strRes = '';
    if (strlen($strText) > 0) {
      $intC = 0;
      $strDot = '.'; //one dot only can be used
      $strSign = 1;
      if (substr($strText, 0, 1) == '-') {
        $strSign = -1;
        $strText = substr($strText, 1, strlen($strText) - 1);
      }
      if (substr($strText, 0, 1) == '+') {
        $strText = substr($strText, 1, strlen($strText) - 1);
      }
      //check if number is in NEPERIAN format like this: 1.43E+7
      $intP = strpos($strText, 'E+');
      if ($intP === false) {
        $intP = strpos($strText, 'E-');
      }
      if ($intP !== false) {
        $strNum = substr($strText, 0, $intP);
        $strLogSign = substr($strText, $intP + 1, 1);
        $strLogNum = substr($strText, $intP + 2);
        $intP = strpos($strNum, '.');
        if ($intP !== false) {
          $strLogNum = $strLogNum - (strlen($strNum) - $intP - 1);
          $strNum = str_replace('.', '', $strNum);
        }
        if ($strLogNum < 0) {
          //todo: for E- and other cases is incomplete
          echo 'Error#32874943';
          exit;
        } else {
          $strText = $strNum . str_repeat('0', $strLogNum);
        }
      }
      do {
        $strCh = substr($strText, $intC, 1);
        if (($strCh == $strDot) or (ord($strCh) >= 48 and ord($strCh) <= 57)) {
          $strRes .= $strCh;
        } else {
          $intC = strlen($strText);
        }
        if ($strCh == $strDot) {
          $strDot = '';
        }
        $intC++;
      } while ($intC < strlen($strText));
    } else {
      $strRes = 0;
    }
    $strRes = $strSign * $strRes;
    return $strRes;
  }

  private static function isNumeric($strText, $onlyInteger = false)
  {
    //is_numeric but really working! NOTE: empty values will returned FALSE ( isNumeric('')=false )
    $strText = trim($strText);
    if (substr($strText, 0, 1) == '-') {
      $strText = substr($strText, 1, strlen($strText) - 1);
    }
    if (strlen($strText) == 0) {
      return false;
    }
    if ($onlyInteger === false) {
      for ($intC = 0; $intC < strlen($strText); $intC++) {
        $intT = ord(substr($strText, $intC, 1));
        if ($intT < 46 or $intT > 57 or $intT == 47) //46=نقطه اعشاری
        {
          return false;
        }
      }
    } else {
      for ($intC = 0; $intC < strlen($strText); $intC++) {
        $intT = ord(substr($strText, $intC, 1));
        if ($intT < 48 or $intT > 57) {
          return false;
        }
      }
    }
    return true;
  }

  private static function instr($strText, $strSubString, $intMode = 0)
  {
    //return TRUE if find strSubString in strText
    //if mode=1, the $strSubString must be CSV and will check if in $strText any of $strSubStrings are exist
    if ($intMode == 0) {
      if (strpos($strText, $strSubString) === false) {
        return false;
      } else {
        return true;
      }
    } elseif ($intMode == 1) {
      $strSubStringS = explode(',', $strSubString);
      for ($intC = 0; $intC < count($strSubStringS); $intC++) {
        if (strpos($strText, $strSubStringS[$intC]) !== false) {
          return true;
        }
      }
      return false;
    }
  }

  public static function getFirstDayOfMonth($georgianDate, $nextMonthCount = 0, $doNotConvertToGeorgian = false)
  {
    $date = Self::convertDateGJ($georgianDate, 'r');
    $dateS = explode('/', $date);
    $year = $dateS[0];
    $month = $dateS[1];
    if ($nextMonthCount) {
      for ($count = 0; $count < $nextMonthCount; $count++) {
        $month++;
        if ($month > 12) {
          $month = 1;
          $year++;
        }
      }
    }
    $res = $year . '/' . $month . '/1';
    if (!$doNotConvertToGeorgian) $res = Self::convertDateJG($res);
    return $res;
  }
}
