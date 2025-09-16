<?php

$router->get('/', function () use ($router) {
    return response()->json($router->app->version());
});

        // $router->group(
        //     ['prefix' => 'api'],
        //     function ($router) {
        //         $router->get('/habit', 'HabitController@index');
        //         $router->post('/habit/done', 'HabitController@done');
        //         $router->get('/habit/reset', 'HabitController@reset');

        //     }
        // );

 $router->get('/habits/last7', 'HabitController@last7');
$router->post('/habits/mark', 'HabitController@markToday');
$router->post('/habits/reset', 'HabitController@reset');





