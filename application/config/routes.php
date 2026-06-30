<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/userguide3/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller'] = 'dashboard';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// Plural-to-singular route mappings
$route['playlist'] = 'playlist/index';
$route['playlist/(:num)'] = 'playlist/view/$1';
$route['playlist/get_playlists_json'] = 'playlist/get_playlists_json';
$route['playlists'] = 'playlist';
$route['playlists/(:any)'] = 'playlist/$1';
$route['favorites'] = 'favorites';
$route['favorites/(:any)'] = 'favorites/$1';
$route['downloads'] = 'download';
$route['downloads/(:any)'] = 'download/$1';
$route['catalog'] = 'catalog';
$route['catalog/page/(:num)'] = 'catalog/index/$1';
$route['now-playing'] = 'player';
$route['song/(:num)'] = 'song/index/$1';
$route['player/stream/(:num)'] = 'player/stream/$1';
$route['player/info/(:num)'] = 'player/info/$1';
$route['player/random'] = 'player/random';
$route['player/lyrics/(:num)'] = 'player/lyrics/$1';
$route['player-audio'] = 'player_audio/index';

// Auth
$route['login'] = 'auth/login';
$route['register'] = 'auth/register';
$route['logout'] = 'auth/logout';

// User profile & settings
$route['profile'] = 'user';
$route['profile/(:any)'] = 'user/$1';
$route['user/(:any)'] = 'user/$1';

// Admin
$route['admin'] = 'admin/index';
$route['admin/(:any)'] = 'admin/$1';
