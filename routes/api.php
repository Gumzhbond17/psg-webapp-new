<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\user_controller;
use App\Http\Controllers\authorise_controller;
use App\Http\Controllers\admin_controller;
use App\Http\Controllers\affected_controller;
use App\Http\Controllers\lookup_controller;
use App\Http\Controllers\cemetery_sacred_controller;
use App\Http\Controllers\paradise_controller;
use App\Http\Controllers\download_controller;
use App\Http\Controllers\fa_controller;
use App\Http\Controllers\AffectedController;
use App\Http\Controllers\GlobalFunctionController;


Route::post('register', [user_controller::class, 'register']);
Route::post('login', [user_controller::class, 'login']);
Route::get('logout', [user_controller::class, 'logout']);


// Authorization
Route::prefix('auth')->middleware(['auth:api'])->group(function () {
    Route::get('/me', [authorise_controller::class, 'me']);
    Route::get('/users', [authorise_controller::class, 'users']);
    Route::get('/auth-access', [authorise_controller::class, 'authAccess']);
    Route::get('/auth-action', [authorise_controller::class, 'authAction']);
    Route::get('/code-menu', [authorise_controller::class, 'codeMenu']);
    Route::get('/code-submenu', [authorise_controller::class, 'codeSubmenu']);
    Route::get('/auth-menu', [authorise_controller::class, 'authMenu']);
    Route::get('/auth-submenu', [authorise_controller::class, 'authSubmenu']);
    Route::post('/add-auth-menu', [authorise_controller::class, 'addAuthMenu']);
    Route::post('/upd-auth-menu', [authorise_controller::class, 'updAuthMenu']);
    Route::post('/add-auth-submenu', [authorise_controller::class, 'addAuthSubmenu']);
    Route::post('/upd-auth-submenu', [authorise_controller::class, 'updAuthSubmenu']);
    Route::post('/update_auth_submenu', [authorise_controller::class, 'update_auth_submenu']);

    Route::post('/reset_password', [authorise_controller::class, 'reset_password']);
    Route::post('/change_password', [authorise_controller::class, 'change_password']);
    Route::post('/confirm_change_password', [authorise_controller::class, 'confirm_change_password']);
    Route::post('/upddate_status_role', [authorise_controller::class, 'upddate_status_role']);
    Route::post('/delete_user', [authorise_controller::class, 'delete_user']);
    Route::post('/delete_submenu', [authorise_controller::class, 'delete_submenu']);
    Route::post('/update_profile', [authorise_controller::class, 'update_profile']);

});

    Route::post('/getauth', [authorise_controller::class, 'authAction']);

// Admin Menu
Route::prefix('admin')->middleware(['auth:api'])->group(function () {
    Route::get('/menu', [admin_controller::class, 'menu']);
    Route::get('/menu-sub', [admin_controller::class, 'menusub']);
    Route::post('/add-menu', [admin_controller::class, 'addMenu']);
    Route::post('/upd-menu', [admin_controller::class, 'updMenu']);
    Route::post('/del-menu', [admin_controller::class, 'delMenu']);
    Route::post('/add-menu-sub', [admin_controller::class, 'addMenusub']);
    Route::post('/upd-menu-sub', [admin_controller::class, 'updMenusub']);
    Route::post('/del-menu-sub', [admin_controller::class, 'delMenusub']);
    Route::get('/emails', [admin_controller::class, 'email']);
    Route::post('/add-email', [admin_controller::class, 'addEmail']);
    Route::post('/upd-email', [admin_controller::class, 'updEmail']);
    Route::post('/del-email', [admin_controller::class, 'delEmail']);
});

// Affected People
// Route::prefix('affected')->middleware(['auth:api'])->group(function () {
//     Route::get('/affected_detail', [affected_controller::class, 'affected_detail']);
//     Route::post('/add_affected', [affected_controller::class, 'add_affected']);
//     Route::post('/update_affected', [affected_controller::class, 'update_affected']);
//     Route::post('/delete_affected', [affected_controller::class, 'delete_affected']);

//     Route::get('/affected_file_detail', [affected_controller::class, 'affected_file_detail']);
//     Route::post('/delete_affected_file', [affected_controller::class, 'delete_affected_file']);

//     Route::get('/land_detail', [affected_controller::class, 'land_detail']);
//     Route::post('/add_land', [affected_controller::class, 'add_land']);
//     Route::post('/update_land', [affected_controller::class, 'update_land']);
//     Route::post('/delete_land', [affected_controller::class, 'delete_land']);

//     Route::get('/land_file_detail', [affected_controller::class, 'land_file_detail']);
//     Route::post('/delete_land_file', [affected_controller::class, 'delete_land_file']);

//     Route::get('/land_detail_detail', [affected_controller::class, 'land_detail_detail']);
//     Route::post('/add_land_detail', [affected_controller::class, 'add_land_detail']);
//     Route::post('/update_land_detail', [affected_controller::class, 'update_land_detail']);
//     Route::post('/delete_land_detail', [affected_controller::class, 'delete_land_detail']);

//     Route::get('/tree_plant_detail', [affected_controller::class, 'tree_plant_detail']);
//     Route::post('/add_tree_plant', [affected_controller::class, 'add_tree_plant']);
//     Route::post('/update_tree_plant', [affected_controller::class, 'update_tree_plant']);
//     Route::post('/delete_tree_plant', [affected_controller::class, 'delete_tree_plant']);

//     Route::get('/rice_product_detail', [affected_controller::class, 'rice_product_detail']);
//     Route::post('/add_rice_product', [affected_controller::class, 'add_rice_product']);
//     Route::post('/update_rice_product', [affected_controller::class, 'update_rice_product']);
//     Route::post('/delete_rice_product', [affected_controller::class, 'delete_rice_product']);

//     Route::get('/building_detail', [affected_controller::class, 'building_detail']);
//     Route::post('/add_building', [affected_controller::class, 'add_building']);
//     Route::post('/update_building', [affected_controller::class, 'update_building']);
//     Route::post('/delete_building', [affected_controller::class, 'delete_building']);

//     Route::get('/building_file_detail', [affected_controller::class, 'building_file_detail']);
//     Route::post('/delete_building_file', [affected_controller::class, 'delete_building_file']);

//     Route::get('/building_detail_detail', [affected_controller::class, 'building_detail_detail']);
//     Route::post('/add_building_detail', [affected_controller::class, 'add_building_detail']);
//     Route::post('/update_building_detail', [affected_controller::class, 'update_building_detail']);
//     Route::post('/delete_building_detail', [affected_controller::class, 'delete_building_detail']);
// });

Route::prefix("affected")->middleware(["auth:api"])->group(function () {
    Route::get("/district-lookup", [AffectedController::class, "districtLookup"]);
    Route::get("/village-lookup", [AffectedController::class, "villageLookup"]);

    Route::get("/affected-data", [AffectedController::class, "affectedData"]);
    Route::post("/add-affected", [AffectedController::class, "addAffected"]);
    Route::post("/update-affected", [AffectedController::class, "updateAffected"]);
    Route::post("/delete-affected", [AffectedController::class, "deleteAffected"]);

    Route::get("/affected-file-data", [AffectedController::class, "affectedFileData"]);
    Route::post("/delete-affected-file", [AffectedController::class, "deleteAffectedFile"]);

    Route::get("/land-data", [AffectedController::class, "landData"]);
    Route::post("/add-land", [AffectedController::class, "addLand"]);
    Route::post("/update-land", [AffectedController::class, "updateLand"]);
    Route::post("/delete-land", [AffectedController::class, "deleteLand"]);

    Route::get("/land-file-data", [AffectedController::class, "landFileData"]);
    Route::post("/delete-land-file", [AffectedController::class, "deleteLandFile"]);

    Route::get("/land-detail-data", [AffectedController::class, "landDetailData"]);
    Route::post("/add-land-detail", [AffectedController::class, "addLandDetail"]);
    Route::post("/update-land-detail", [AffectedController::class, "updateLandDetail"]);
    Route::post("/delete-land-detail", [AffectedController::class, "deleteLandDetail"]);

    Route::get("/tree-plant-data", [AffectedController::class, "treePlantData"]);
    Route::post("/add-tree-plant", [AffectedController::class, "addTreePlant"]);
    Route::post("/update-tree-plant", [AffectedController::class, "updateTreePlant"]);
    Route::post("/delete-tree-plant", [AffectedController::class, "deleteTreePlant"]);

    Route::get("/rice-product-data", [AffectedController::class, "riceProductData"]);
    Route::post("/add-rice-product", [AffectedController::class, "addRiceProduct"]);
    Route::post("/update-rice-product", [AffectedController::class, "updateRiceProduct"]);
    Route::post("/delete-rice-product", [AffectedController::class, "deleteRiceProduct"]);

    Route::get("/building-data", [AffectedController::class, "buildingData"]);
    Route::post("/add-building", [AffectedController::class, "addBuilding"]);
    Route::post("/update-building", [AffectedController::class, "updateBuilding"]);
    Route::post("/delete-building", [AffectedController::class, "deleteBuilding"]);

    Route::get("/building-file-data", [AffectedController::class, "buildingFileData"]);
    Route::post("/delete-building-file", [AffectedController::class, "deleteBuildingFile"]);

    Route::get("/building-detail-data", [AffectedController::class, "buildingDetailData"]);
    Route::post("/add-building-detail", [AffectedController::class, "addBuildingDetail"]);
    Route::post("/update-building-detail", [AffectedController::class, "updateBuildingDetail"]);
    Route::post("/delete-building-detail", [AffectedController::class, "deleteBuildingDetail"]);
});

// Cemetery Scared
Route::prefix('cemetery')->middleware(['auth:api'])->group(function () {
    Route::get('/cemetery_detail', [cemetery_sacred_controller::class, 'cemetery_detail']);
    Route::get('/cemetery_file_detail', [cemetery_sacred_controller::class, 'cemetery_file_detail']);

    Route::post('/add_cemetery', [cemetery_sacred_controller::class, 'add_cemetery']);
    Route::post('/update_cemetery', [cemetery_sacred_controller::class, 'update_cemetery']);
    Route::post('/delete_cemetery', [cemetery_sacred_controller::class, 'delete_cemetery']);
    Route::post('/delete_cemetery_file', [cemetery_sacred_controller::class, 'delete_cemetery_file']);

});

// Paradise & Forest Reserve
Route::prefix('paradise')->middleware(['auth:api'])->group(function () {
    Route::get('/paradise_detail', [paradise_controller::class, 'paradise_detail']);
    Route::get('/paradise_file_detail', [paradise_controller::class, 'paradise_file_detail']);

    Route::post('/add_paradise', [paradise_controller::class, 'add_paradise']);
    Route::post('/update_paradise', [paradise_controller::class, 'update_paradise']);
    Route::post('/delete_paradise', [paradise_controller::class, 'delete_paradise']);
    Route::post('/delete_paradise_file', [paradise_controller::class, 'delete_paradise_file']);

});

// Finance & Accounting
Route::prefix('fa')->middleware(['auth:api'])->group(function () {
    Route::get("/fetch_table", [fa_controller::class, "fetch_table"]);
    Route::get("/authorise_user", [fa_controller::class, "authorise_user"]);
    Route::get("/authorise_name_list", [fa_controller::class, "authorise_name_list"]);
    Route::get("/authorise_detail", [fa_controller::class, "authorise_detail"]);
    Route::post("/add_authorise", [fa_controller::class, "add_authorise"]);
    Route::post("/update_authorise", [fa_controller::class, "update_authorise"]);
    Route::post("/delete_authorise", [fa_controller::class, "delete_authorise"]);
    Route::post('/update_exchange', [fa_controller::class, 'update_exchange']);
    Route::get("/payment_detail", [fa_controller::class, "payment_detail"]);
    Route::post('/add_payment', [fa_controller::class, 'add_payment']);
    Route::post('/update_payment', [fa_controller::class, 'update_payment']);
    Route::post('/delete_payment', [fa_controller::class, 'delete_payment']);
    Route::post('/update_payment_status', [fa_controller::class, 'update_payment_status']);

});

// Global
Route::prefix("global")->middleware(["auth:api"])->group(function () {
    Route::get("/fetch-table", [GlobalFunctionController::class, "fetchTable"]);
    Route::post("/delete-record", [GlobalFunctionController::class, "deleteRecord"]);

    
});



// Lookup code
Route::prefix('lookup')->middleware(['auth:api'])->group(function () {
    Route::get('/lookup_detail', [lookup_controller::class, 'lookup_detail']);
    Route::get('/price_detail', [lookup_controller::class, 'price_detail']);
    Route::get('/code_detail', [lookup_controller::class, 'code_detail']);
    Route::get('/forest_type_detail', [lookup_controller::class, 'forest_type_detail']);
    Route::get('/province_detail', [lookup_controller::class, 'province_detail']);
    Route::get('/district_detail', [lookup_controller::class, 'district_detail']);
    Route::get('/village_detail', [lookup_controller::class, 'village_detail']);
    Route::get('/land_unit_price_detail', [lookup_controller::class, 'land_unit_price_detail']);
    Route::get('/agricultural_tree_unit_price_detail', [lookup_controller::class, 'agricultural_tree_unit_price_detail']);
    Route::get('/industry_tree_unit_price_detail', [lookup_controller::class, 'industry_tree_unit_price_detail']);
    Route::get('/plant_unit_price_detail', [lookup_controller::class, 'plant_unit_price_detail']);
    Route::get('/unit_price_detail', [lookup_controller::class, 'unit_price_detail']);
    Route::get('/rice_product_unit_price_detail', [lookup_controller::class, 'rice_product_unit_price_detail']);
    Route::post('/add_code', [lookup_controller::class, 'add_code']);
    Route::post('/upd_code', [lookup_controller::class, 'update_code']);
    Route::post('/add_province', [lookup_controller::class, 'add_province']);
    Route::post('/upd_province', [lookup_controller::class, 'update_province']);
    Route::post('/add_district', [lookup_controller::class, 'add_district']);
    Route::post('/upd_district', [lookup_controller::class, 'update_district']);
    Route::post('/add_village', [lookup_controller::class, 'add_village']);
    Route::post('/upd_village', [lookup_controller::class, 'update_village']);
    Route::post('/add_land_unit_price', [lookup_controller::class, 'add_land_unit_price']);
    Route::post('/upd_land_unit_price', [lookup_controller::class, 'update_land_unit_price']);
    Route::post('/add_agricultural_tree_unit_price', [lookup_controller::class, 'add_agricultural_tree_unit_price']);
    Route::post('/upd_agricultural_tree_unit_price', [lookup_controller::class, 'update_agricultural_tree_unit_price']);
    Route::post('/add_industry_tree_unit_price', [lookup_controller::class, 'add_industry_tree_unit_price']);
    Route::post('/upd_industry_tree_unit_price', [lookup_controller::class, 'update_industry_tree_unit_price']);
    Route::post('/add_plant_unit_price', [lookup_controller::class, 'add_plant_unit_price']);
    Route::post('/upd_plant_unit_price', [lookup_controller::class, 'update_plant_unit_price']);
    Route::post('/add_unit_price', [lookup_controller::class, 'add_unit_price']);
    Route::post('/upd_unit_price', [lookup_controller::class, 'update_unit_price']);
    Route::post('/add_rice_product_unit_price', [lookup_controller::class, 'add_rice_product_unit_price']);
    Route::post('/upd_rice_product_unit_price', [lookup_controller::class, 'update_rice_product_unit_price']);
    Route::post('/del_record', [lookup_controller::class, 'delete_record']);
});


// Download
Route::prefix('download')->controller(download_controller::class)->group(function () {
    Route::get('/affected_file/{file}', 'affected_file');
    Route::get('/land_file/{file}', 'land_file');
    Route::get('/building_file/{file}', 'building_file');
    Route::get('/cemetery_file/{file}', 'cemetery_file');
    Route::get('/paradise_file/{file}', 'paradise_file');
});







// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

