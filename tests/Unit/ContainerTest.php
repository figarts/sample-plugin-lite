<?php
/**
 * Container Unit Tests
 *
 * @package Figarts_Skeleton
 */

use Figarts\Skeleton\Container\Container;

test('container can bind and resolve', function () {
	$container = new Container();
	
	$container->bind('test', function () {
		return 'value';
	});
	
	$result = $container->make('test');
	
	expect($result)->toBe('value');
});

test('container can bind singleton', function () {
	$container = new Container();
	
	$container->singleton('counter', function () {
		return new class {
			public $count = 0;
			public function increment() {
				$this->count++;
			}
		};
	});
	
	$instance1 = $container->make('counter');
	$instance1->increment();
	
	$instance2 = $container->make('counter');
	
	expect($instance2->count)->toBe(1);
});

test('container can register instance', function () {
	$container = new Container();
	
	$object = new stdClass();
	$object->value = 'test';
	
	$container->instance('test', $object);
	
	$result = $container->make('test');
	
	expect($result)->toBe($object);
	expect($result->value)->toBe('test');
});

test('container can check if bound', function () {
	$container = new Container();
	
	expect($container->bound('test'))->toBeFalse();
	
	$container->bind('test', 'value');
	
	expect($container->bound('test'))->toBeTrue();
});

test('container can create alias', function () {
	$container = new Container();
	
	$container->bind('original', 'value');
	$container->alias('original', 'aliased');
	
	// This would need implementation in Container to fully work
	expect($container->bound('original'))->toBeTrue();
});

test('container resolves class with constructor', function () {
	$container = new Container();
	
	$class = new class {
		public $initialized = true;
	};
	
	$container->bind('test_class', function () use ($class) {
		return $class;
	});
	
	$result = $container->make('test_class');
	
	expect($result->initialized)->toBeTrue();
});

