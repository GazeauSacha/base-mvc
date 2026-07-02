<?php

namespace App\Controllers;

use App\Models\Hero;
use App\Models\Review;

class HeroController extends BaseController {

public static function list() {
    $search = $_GET['search'] ?? '';
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $perPage = 6;
    $offset = ($page - 1) * $perPage;

    $allHeroes = Hero::search($search);
    $total = count($allHeroes);

    $list = array_slice($allHeroes, $offset, $perPage);

    self::loadView('hero/list', [
        'list' => $list,
        'search' => $search,
        'page' => $page,
        'totalPages' => ceil($total / $perPage),
    ]);
}
    public static function detail ($id) {
        $list = Review::getByHero($id);
        self::loadView('hero/detail', [
            'hero' => Hero::find($id),
            'reviews' => $list,
        ]);
    }

    public static function add () {

        self::loadView('hero/form');
    }

    public static function save() {
        $hero = new Hero();
        $hero->name = $_POST['name'];
        $hero->alias = $_POST['alias'];
        $hero->powers = $_POST['powers'];
        $hero->short_description = $_POST['short_description'];
        $hero->long_description = $_POST['long_description'];
        $hero->image = $_POST['image'];
        $success = $hero->save();

        if($success){
            parent::redirect('/heros');
        }else {
            echo 'Error';
        }

        }

}