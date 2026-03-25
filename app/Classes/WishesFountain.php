<?php
/**
 * Created by PhpStorm.
 * User: antoniobaez
 * Date: 27/10/20
 * Time: 3:44 PM
 */

namespace App\Classes;

use Session;
use Hash;
use URL;
use Html;
use File;
use Exception;
use Auth;
use App\Models\User;
use App\Models\ProfilePicturesByUser;

class WishesFountain
{

    /**
     * Get a group of variables.
     *
     * @return \Illuminate\Http\Response
     */
    public static function getCurrentUser()
    {

        $fields = array(
            "id" => Auth::user()->id,
            "username" => Auth::user()->username,
            "email" => Auth::user()->email,
            "name" => Auth::user()->name,
            "last_name" => Auth::user()->last_name,
            "address" => Auth::user()->address,
            "password" => Auth::user()->password,
            "description" => Auth::user()->description,
            "remember_token" => Auth::user()->remember_token,
            "created_at" => Auth::user()->created_at,
            "updated_at" => Auth::user()->update_at,
            "deleted_at" => Auth::user()->delete_at,
        );


        $picture = ProfilePicturesByUser::where("id_user", Auth::user()->id)
                                ->where("status", 1)
                                ->first();

        //dd($picture);

        if(!$picture){
            $fields['picture'] = URL::to('dashboard/assets/img/no-photo.png');
        }else{
            $fields['picture'] = URL::to($picture->picture_path);
        }

        return $fields;
    }

    /**
     * Get site information
     *
     * @return String
     */
    public static function getSiteInformation()
    {
        return ' Wishes Fountain 2020';
    }

        /**
     * Get site information
     *
     * @return String
     */
    public static function getAppName()
    {
        return 'Wishes Fountain';
    }

    /**
     * Date Format
     *
     * @return String
     */
    public static function wf_setDateFormat($datetime)
    {
        return date("d/m/Y", strtotime($datetime));
    }

    /**
     * Date Format
     *
     * @return String
     */
    public static function wf_getPathFileDocument($name_post, $module, $submodule)
    {
        //return str_replace(" ","_",WishesFountain::deleteSimbols($module)).'/'.str_replace(" ","-",WishesFountain::deleteSimbols($submodule)).'/'.str_replace(" ","-",WishesFountain::deleteSimbols($file)).'.pdf';
        return str_replace(" ","_",WishesFountain::deleteSimbols($module)).'/'.str_replace(" ","-",WishesFountain::deleteSimbols($submodule)).'/'.str_replace(" ","-",WishesFountain::deleteSimbols($name_post));
    }

    /**
     * create a path format
     *
     * @return String
     */
    public static function wf_makeDocName($string)
    {
        return str_replace(" ","_",WishesFountain::deleteSimbols($string));
    }

    /**
     * create a path format
     *
     * @return String
     */
    public static function wf_makeFileName($string)
    {
        return str_replace(" ","-",WishesFountain::deleteSimbols($string));
    }

    /**
     * create a route format
     *
     * @return String
     */
    public static function wf_makeRouteModule($module, $submodule = null){

        //return '/module/'.$module.'/submodule/'.$submodule.'/posts';
        return '/module/'.$module.'/posts';

    }

    /**
     * create a route format
     *
     * @return String
     */
    public static function wf_makeRoutePost($module, $submodule, $post){

        return '/module/'.$module.'/submodule/'.$submodule.'/post/'.$post;

    }
    
    /**
     * create a path format
     *
     * @return String
     */
    private static function createRouteFormat($string)
    {
        return str_replace(" ","-",WishesFountain::deleteSimbols($string));
    }

    private static function deleteSimbols($text)
    {
        $text = htmlentities($text, ENT_QUOTES, 'UTF-8');
        $text = strtolower($text);
        $patron = array (
            // Espacios, puntos y comas por guion
            //'/[\., ]+/' => ' ',

            // Vocales
            '/\+/' => '',
            '/&agrave;/' => 'a',
            '/&egrave;/' => 'e',
            '/&igrave;/' => 'i',
            '/&ograve;/' => 'o',
            '/&ugrave;/' => 'u',

            '/&aacute;/' => 'a',
            '/&eacute;/' => 'e',
            '/&iacute;/' => 'i',
            '/&oacute;/' => 'o',
            '/&uacute;/' => 'u',

            '/&acirc;/' => 'a',
            '/&ecirc;/' => 'e',
            '/&icirc;/' => 'i',
            '/&ocirc;/' => 'o',
            '/&ucirc;/' => 'u',

            '/&atilde;/' => 'a',
            '/&etilde;/' => 'e',
            '/&itilde;/' => 'i',
            '/&otilde;/' => 'o',
            '/&utilde;/' => 'u',

            '/&auml;/' => 'a',
            '/&euml;/' => 'e',
            '/&iuml;/' => 'i',
            '/&ouml;/' => 'o',
            '/&uuml;/' => 'u',

            '/&auml;/' => 'a',
            '/&euml;/' => 'e',
            '/&iuml;/' => 'i',
            '/&ouml;/' => 'o',
            '/&uuml;/' => 'u',

            // Otras letras y caracteres especiales
            '/&aring;/' => 'a',
            '/&ntilde;/' => 'n',

            // Agregar aqui mas caracteres si es necesario

        );

        $text = preg_replace(array_keys($patron),array_values($patron),$text);
        return $text;
    }

    private static function sanear_string($string)
    {

        $string = trim($string);

        $string = str_replace(
            array('á', 'à', 'ä', 'â', 'ª', 'Á', 'À', 'Â', 'Ä'),
            array('a', 'a', 'a', 'a', 'a', 'A', 'A', 'A', 'A'),
            $string
        );

        $string = str_replace(
            array('é', 'è', 'ë', 'ê', 'É', 'È', 'Ê', 'Ë'),
            array('e', 'e', 'e', 'e', 'E', 'E', 'E', 'E'),
            $string
        );

        $string = str_replace(
            array('í', 'ì', 'ï', 'î', 'Í', 'Ì', 'Ï', 'Î'),
            array('i', 'i', 'i', 'i', 'I', 'I', 'I', 'I'),
            $string
        );

        $string = str_replace(
            array('ó', 'ò', 'ö', 'ô', 'Ó', 'Ò', 'Ö', 'Ô'),
            array('o', 'o', 'o', 'o', 'O', 'O', 'O', 'O'),
            $string
        );

        $string = str_replace(
            array('ú', 'ù', 'ü', 'û', 'Ú', 'Ù', 'Û', 'Ü'),
            array('u', 'u', 'u', 'u', 'U', 'U', 'U', 'U'),
            $string
        );

        $string = str_replace(
            array('ñ', 'Ñ', 'ç', 'Ç'),
            array('n', 'N', 'c', 'C',),
            $string
        );

        //Esta parte se encarga de eliminar cualquier caracter extraño
        /*$string = str_replace(
            array("\", "¨", "º", "-", "~",
             "#", "@", "|", "!", """,
             "·", "$", "%", "&", "/",
             "(", ")", "?", "'", "¡",
             "¿", "[", "^", "<code>", "]",
             "+", "}", "{", "¨", "´",
             ">", "< ", ";", ",", ":",
             ".", " "),
        '',
        $string
    );*/

    return $string;
    }
}