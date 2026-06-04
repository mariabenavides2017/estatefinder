<?php

   

class CRM_Utils_Array {

  /**
   * if the key exists in the list returns the associated value
   *
   * @access public
   *
   * @param array  $list  the array to be searched
   * @param string $key   the key value
   *
   * @return value if exists else null
   * @static
   * @access public
   *
   */
  static function value( $key, &$list, $default = null ) {
    if ( is_array( $list ) ) {
      return array_key_exists( $key, $list ) ? $list[$key] : $default;
    }
    return $default;
  }

  /**
   * Given a parameter array and a key to search for,
   * search recursively for that key's value.
   *
   * @param array $values     The parameter array
   * @param string $key       The key to search for
   * @return mixed            The value of the key, or null.
   * @access public
   * @static
   */
  static function retrieveValueRecursive(&$params, $key) {
    if (! is_array($params)) {
      return null;
    }
    else if ($value = CRM_Utils_Array::value($key, $params)) {
      return $value;
    }
    else {
      foreach ($params as $subParam) {
        if ( is_array( $subParam ) && 
                     $value = self::retrieveValueRecursive( $subParam, $key ) ) {
          return $value;
        }
      }
    }
    return null;
  }

  /**
   * if the value exists in the list returns the associated key
   *
   * @access public
   *
   * @param list  the array to be searched
   * @param value the search value
   *
   * @return key if exists else null
   * @static
   * @access public
   *
   */
  static function key( $value, &$list ) {
    if ( is_array( $list ) ) {
      $key = array_search( $value, $list );

      // array_search returns key if found, false otherwise 
      // it may return values like 0 or empty string which
      // evaluates to false
      // hence we must use identical comparison operator
      return ($key === false) ? null : $key;
    }
    return null;
  }

  static function &xml( &$list, $depth = 1, $seperator = "\n" ) {
    $xml = '';
    foreach ( $list as $name => $value ) {
      $xml .= str_repeat( ' ', $depth * 4 );
      if ( is_array( $value ) ) {
        $xml .= "<{$name}>{$seperator}";
        $xml .= self::xml( $value, $depth + 1, $seperator );
        $xml .= str_repeat( ' ', $depth * 4 );
        $xml .= "</{$name}>{$seperator}";
      }
      else {
        // make sure we escape value
        $value = self::escapeXML( $value );
        $xml .= "<{$name}>$value</{$name}>{$seperator}";
      }
    }
    return $xml;
  }

  static function escapeXML( $value ) {
    static $src = null;
    static $dst = null;

    if ( ! $src ) {
      $src = array('&'    , '<'   , '>'   , '' );
      $dst = array('&amp;', '&lt;', '&gt;', ','  );
    }

    return str_replace( $src, $dst, $value );
  }

  static function flatten( &$list, &$flat, $prefix = '', $seperator = "." ) {
    foreach ( $list as $name => $value ) {
      $newPrefix = ( $prefix ) ? $prefix . $seperator . $name : $name;
      if ( is_array( $value ) ) {
        self::flatten( $value, $flat, $newPrefix, $seperator );
      }
      else {
        if ( ! empty( $value ) ) {
          $flat[$newPrefix] = $value;
        }
      }
    }
  }

  /**
   * Funtion to merge to two arrays recursively
   *
   * @param array $a1
   * @param array $a2
   *
   * @return  $a3
   * @static
   */
  static function crmArrayMerge( $a1, $a2 ) {
    if ( empty($a1) ) {
      return $a2;
    }

    if ( empty( $a2 ) ) {
      return $a1;
    }

    $a3 = array();
    foreach ( $a1 as $key => $value) {
      if ( array_key_exists($key, $a2) && 
                 is_array($a2[$key]) && is_array($a1[$key]) ) {
        $a3[$key] = array_merge($a1[$key], $a2[$key]);
      }
      else {
        $a3[$key] = $a1[$key];
      }
    }

    foreach ( $a2 as $key => $value) {
      if ( array_key_exists($key, $a1) ) {
        // already handled in above loop
        continue;
      }
      $a3[$key] = $a2[$key];
    }

    return $a3;
  }

  static function isHierarchical( &$list ) {
    foreach ( $list as $n => $v ) {
      if ( is_array( $v ) ) {
        return true;
      }
    }
    return false;
  }

  /**
   * Array deep copy
   *
   * @params  array  $array
   * @params  int    $maxdepth
   * @params  int    $depth
   *
   * @return  array  copy of the array
   *
   * @static
   * @access public
   */
  static function array_deep_copy( &$array, $maxdepth = 50, $depth = 0 ) {
    if ( $depth > $maxdepth ) {
      return $array;
    }
    $copy = array();
    foreach ( $array as $key => $value ) {
      if ( is_array( $value ) ) {
        array_deep_copy( $value, $copy[$key], $maxdepth, ++$depth);
      }
      else {
        $copy[$key] = $value;
      }
    }
    return $copy;
  }

  /**
   * Array splice function that preserves associative keys
   * defauly php array_splice function doesnot preserve keys
   * So specify start and end of the array that you want to remove
   *
   * @param  array    $params  array to slice
   * @param  Integer  $start
   * @param  Integer  $end
   *
   * @return  void
   * @static
   */
  static function crmArraySplice( &$params, $start, $end ) {
    // verify start and end date
    if ( $start < 0 ) {
      $start = 0;
    }
    if ( $end > count( $params ) ) {
      $end = count( $params );
    }

    $i = 0;

    // procees unset operation
    foreach ( $params as $key => $value ) {
      if ( $i >= $start && $i < $end ) {
        unset( $params[$key] );
      }
      $i++;
    }
  }

  /**
   * Function for case insensitive in_array search
   *
   * @param $value             value or search string
   * @param $params            array that need to be searched
   * @param $caseInsensitive   boolean true or false
   *
   * @static
   */
  static function crmInArray( $value, $params, $caseInsensitive = true ) {
    foreach ( $params as $item) {
      if ( is_array($item) ) {
        $ret = crmInArray( $value, $item, $caseInsensitive );
      }
      else {
        $ret = ($caseInsensitive) ? strtolower($item) == strtolower($value) : $item == $value;
        if ( $ret ) {
          return $ret;
        }
      }
    }
    return false;
  }

  /**
   * This function is used to convert associative array names to values
   * and vice-versa.
   *
   * This function is used by both the web form layer and the api. Note that
   * the api needs the name => value conversion, also the view layer typically
   * requires value => name conversion
   */
  static function lookupValue( &$defaults, $property, $lookup, $reverse ) {
    $id = $property . '_id';

    $src = $reverse ? $property : $id;
    $dst = $reverse ? $id        : $property;

    if ( ! array_key_exists( strtolower($src), array_change_key_case( $defaults, CASE_LOWER )) ) {
      return false;
    }

    $look = $reverse ? array_flip( $lookup ) : $lookup;

    //trim lookup array, ignore . ( fix for CRM-1514 ), eg for prefix/suffix make sure Dr. and Dr both are valid
    $newLook = array();
    foreach ( $look as $k => $v) {
      $newLook[trim($k, ".")] = $v;
    }

    $look = $newLook;

    if (is_array($look)) {
      if ( ! array_key_exists( trim(strtolower( $defaults[strtolower($src)] ), '.'),   array_change_key_case( $look, CASE_LOWER )) ) {
        return false;
      }
    }

    $tempLook = array_change_key_case( $look, CASE_LOWER);

    $defaults[$dst] = $tempLook[trim(strtolower( $defaults[strtolower($src)] ), '.')];
    return true;
  }

  /**
   *  Function to check if give array is empty
   *  @param array $array array that needs to be check for empty condition
   *
   *  @return boolean true is array is empty else false
   *  @static
   */
  static function crmIsEmptyArray( $array = array() ) {
    if ( !is_array( $array ) ) {
      return true;
    }
    foreach ( $array as $element ) {
      if ( is_array( $element ) ) {
        if ( !self::crmIsEmptyArray($element) ) {
          return false;
        }
      }
      elseif ( isset( $element ) ) {
        return false;
      }
    }
    return true;
  }
}

// TODO: Replace this manual TCPDF bundle with: composer require tecnickcom/tcpdf
// After upgrading, replace manual require_once calls in bankletter.php with: require_once 'vendor/autoload.php';
// This class extends TCPDF — verify it remains compatible with the installed Composer version.
  class CRM_Utils_PDF_Label extends TCPDF {

    // make these properties public due to
    // CRM-5880
    public $averyName  = '';       // Name of format
    public $marginLeft = 0;        // Left margin of labels
    public $marginTop  = 0;        // Top margin of labels
    public $xSpace     = 0;        // Horizontal space between 2 labels
    public $ySpace     = 0;        // Vertical space between 2 labels
    public $xNumber    = 0;        // Number of labels horizontally
    public $yNumber    = 0;        // Number of labels vertically
    public $width      = 0;        // Width of label
    public $height     = 0;        // Height of label
    public $charSize   = 10;       // Character size
    public $lineHeight = 10;       // Default line height
    public $metric     = 'mm';     // Type of metric for labels.. Will help to calculate good values
    public $metricDoc  = 'mm';     // Type of metric for the document
    public $fontName   = 'symbol'; // Name of the font
    public $countX     = 0;
    public $countY     = 0;
    
    // Listing of labels size
    protected  $averyLabels =
        array (
               '5160' => array('name' => '5160', 'paper-size' => 'letter', 'metric' => 'mm',
                               'lMargin' => 4.7625, 'tMargin' => 12.7, 'NX' => 3, 'NY' => 10,
                               'SpaceX' => 3.96875, 'SpaceY' => 0, 'width' => 65.875, 
                   //'height' => 25.4,
                   'height' => 26,
                               'font-size' => 8),
               '5161' => array('name' => '5161', 'paper-size' => 'letter', 'metric' => 'mm',  
                               'lMargin' => 0.967, 'tMargin' => 10.7, 'NX' => 2, 'NY' => 10, 
                               'SpaceX' => 3.967, 'SpaceY' => 0, 'width' => 101.6,
                               'height' => 25.4, 'font-size' => 8),
               '5162' => array('name' => '5162', 'paper-size' => 'letter', 'metric' => 'mm', 
                               'lMargin' => 0.97, 'tMargin' => 20.224, 'NX' => 2, 'NY' => 7, 
                               'SpaceX' => 4.762, 'SpaceY' => 0, 'width' => 100.807, 
                               'height' => 35.72, 'font-size' => 8),
               '5163' => array('name' => '5163', 'paper-size' => 'letter', 'metric' => 'mm',
                               'lMargin' => 1.762,'tMargin' => 10.7, 'NX' => 2,
                               'NY' => 5, 'SpaceX' => 3.175, 'SpaceY' => 0, 'width' => 101.6,
                               'height' => 50.8, 'font-size' => 8),
               '5164' => array('name' => '5164', 'paper-size' => 'letter', 'metric' => 'in',
                               'lMargin' => 0.148, 'tMargin' => 0.5, 'NX' => 2, 'NY' => 3, 
                               'SpaceX' => 0.2031, 'SpaceY' => 0, 'width' => 4.0, 'height' => 3.33,
                               'font-size' => 12),
               '8600' => array('name' => '8600', 'paper-size' => 'letter', 'metric' => 'mm',
                               'lMargin' => 7.1, 'tMargin' => 19, 'NX' => 3, 'NY' => 10,
                               'SpaceX' => 9.5, 'SpaceY' => 3.1, 'width' => 66.6,
                               'height' => 25.4, 'font-size' => 8),
               'L7160' => array('name' => 'L7160', 'paper-size' => 'A4', 'metric' => 'mm', 'lMargin' => 6,
                                'tMargin' => 15.1, 'NX' => 3, 'NY' => 7, 'SpaceX' => 2.5, 'SpaceY' => 0,
                                'width' => 63.5, 'height' => 38.1, 'font-size' => 9),
               'L7161' => array('name' => 'L7161', 'paper-size' => 'A4', 'metric' => 'mm', 'lMargin' => 6,
                                'tMargin' => 9, 'NX' => 3, 'NY' => 6, 'SpaceX'=> 5, 'SpaceY' => 2,
                                'width' => 63.5, 'height' => 46.6, 'font-size' => 9),
               'L7163' => array('name' => 'L7163', 'paper-size' => 'A4', 'metric' => 'mm', 'lMargin' => 5,
                                'tMargin' => 15, 'NX' => 2, 'NY' => 7, 'SpaceX' => 2.5, 'SpaceY' => 0,
                                'width' => 99.1, 'height' => 38.1, 'font-size' => 9)
               );
   
    /**
     * Constructor 
     *
     * @param $format type of label ($_AveryValues)
     * @param unit type of unit used we can define your label properties in inches by setting metric to 'in'
     *
     * @access public
     */

   function __construct ($format, $unit='mm') {
       if (is_array($format)) {
           // Custom format
           $tFormat = $format;
       } else {
           // Avery format
           $tFormat = $this->averyLabels[$format];
       }
       
       parent::__construct('P', $tFormat['metric'], $tFormat['paper-size']);
       $this->SetFormat($tFormat);
//     $this->SetFontName('Arial'); uncomment this to use non-default font
       $this->SetMargins(0,0);
       $this->SetAutoPageBreak(false);
       
       $this->metricDoc = $unit;
       // Start at the given label position
       //  if ($posX > 1) $posX--; else $posX=0;
       //         if ($posY > 1) $posY--; else $posY=0;
       //         if ($posX >=  $this->xNumber) $posX =  $this->xNumber-1;
       //         if ($posY >=  $this->yNumber) $posY =  $this->yNumber-1;
       //         $this->countX = $posX;
       //         $this->countY = $posY;
       
       if($format == CRM_Utils_Array::value('name',$averyLabels) ){
           if ($averyLabels['lMargin'] > 1) $averyLabels['lMargin']--; else $averyLabels['lMargin']=0;
           if ($averyLabels['tMargin'] > 1) $averyLabels['tMargin']--; else $averyLabels['tMargin']=0;
           if ($averyLabels['lMargin'] >=  $this->xNumber) $averyLabels['lMargin'] =  $this->xNumber-1;
           if ($averyLabels['tMargin'] >=  $this->yNumber) $averyLabels['tMargin'] =  $this->yNumber-1;
           $this->countX = $averyLabels['lMargin'];
           $this->countY = $averyLabels['tMargin'];
       }
   }
    
   /*
    * function to convert units (in to mm, mm to in)
    *
    */ 
    function ConvertMetric ($value, $src, $dest) {
        if ($src != $dest) {
            $tab['in'] = 39.37008;
            $tab['mm'] = 1000;
            return $value * $tab[$dest] / $tab[$src];
        } else {
            return $value;
        }
    }
    /*
     * function to Give the height for a char size given.
     */
    function GetHeightChars($pt) {
        // Array matching character sizes and line heights
        $tableHauteurChars = array(6 => 2, 7 => 2.5, 8 => 3, 9 => 4, 10 => 5, 11 => 6, 12 => 7, 13 => 8, 14 => 9, 15 => 10);
        if (in_array($pt, array_keys($tableHauteurChars))) {
            return $tableHauteurChars[$pt];
        } else {
            return 100; // There is a prob..
        }
    }
    /*
     * function to convert units (in to mm, mm to in)
     * $format Type of $averyName
     */ 
    function SetFormat($format) {
        $this->metric     = $format['metric'];
        $this->averyName  = $format['name'];
        $this->marginLeft = $this->ConvertMetric ($format['lMargin'], $this->metric, $this->metricDoc);
        $this->marginTop  = $this->ConvertMetric ($format['tMargin'], $this->metric, $this->metricDoc);
        $this->xSpace     = $this->ConvertMetric ($format['SpaceX'], $this->metric, $this->metricDoc);
        $this->ySpace     = $this->ConvertMetric ($format['SpaceY'], $this->metric, $this->metricDoc);
        $this->xNumber    = $format['NX'];
        $this->yNumber    = $format['NY'];
        $this->width      = $this->ConvertMetric ($format['width'], $this->metric, $this->metricDoc);
        $this->height     = $this->ConvertMetric ($format['height'], $this->metric, $this->metricDoc);
        $this->LabelSetFontSize($format['font-size']);
    }
    /*
     * function to set the character size
     * $pt weight of character
     */
    function LabelSetFontSize($pt) {
        if ($pt > 3) {
            $this->charSize = $pt;
            $this->lineHeight = $this->GetHeightChars($pt);
            $this->SetFontSize($this->charSize);
        }
    }
    /*
     * Method to change font name
     *
     * $fontname name of font 
     */
    function SetFontName($fontname) {
        if ($fontname != '') {
            $this->fontName = $fontname;
            $this->SetFont($this->fontName);
        }
    }
    
    /*
     * function to Print a label
     */
    function AddPdfLabel($texte) {
        $posX = $this->marginLeft+($this->countX*($this->width+$this->xSpace));
        $posY = $this->marginTop+($this->countY*($this->height+$this->ySpace));
        $this->SetXY($posX+3, $posY+3);
        $maxwidth = $this->width;
        //wrap the text if it's width is greater than maxwidth 
//      $this->wordWrap( $texte, $maxwidth); not supported by TCPDF, which does its own wrapping
        $this->MultiCell($this->width, $this->lineHeight, $texte);
        $this->countY++;
        
        if ($this->countY == $this->yNumber) {
            // End of column reached, we start a new one
            $this->countX++;
            $this->countY=0;
        }
        
        if ($this->countX == $this->xNumber) {
            // Page full, we start a new one
            $this->countX=0;
            $this->countY=0;
        }
        
        // We are in a new page, then we must add a page
        if (($this->countX ==0) and ($this->countY==0)) {
            $this->AddPage();
        }
    }
    
}
   
?>
