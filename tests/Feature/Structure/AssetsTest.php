<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use TallStackUi\Http\Controllers\TallStackUiAssetsController;

test('contains all methods')
    ->expect(TallStackUiAssetsController::class)
    ->toHaveMethod('script')
    ->toHaveMethod('style');

test('aborts with 404 when the requested script file does not exist', function () {
    $controller = new TallStackUiAssetsController;

    try {
        $controller->script('non-existent-chunk-'.uniqid().'.js.map');
        $this->fail('Expected HttpException was not thrown.');
    } catch (HttpException $e) {
        expect($e->getStatusCode())->toBe(404);
    }
});

test('aborts with 404 when the requested style file does not exist', function () {
    $controller = new TallStackUiAssetsController;

    try {
        $controller->style('non-existent-chunk-'.uniqid().'.css');
        $this->fail('Expected HttpException was not thrown.');
    } catch (HttpException $e) {
        expect($e->getStatusCode())->toBe(404);
    }
});

// On Windows a backslash separates directories, so it must never reach the
// controller. The route is asserted because a Unix disk answers 404 anyway.
it('cannot match an asset name holding a backslash', function (string $route) {
    Route::getRoutes()->match(Request::create("/tallstackui/{$route}/..%5C..%5C.env"));
})->with(['script', 'style'])->throws(NotFoundHttpException::class);

it('can serve every built asset', function () {
    $files = array_filter(glob(__DIR__.'/../../../dist/*'), is_file(...));

    expect($files)->not->toBeEmpty();

    foreach ($files as $file) {
        $route = str_ends_with($file, '.css') ? 'style' : 'script';

        $this->get("/tallstackui/{$route}/".basename($file))->assertOk();
    }
});
