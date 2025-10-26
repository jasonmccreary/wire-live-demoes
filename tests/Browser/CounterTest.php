<?php

it('counts stuff', function () {
    $page = visit('/counter');

    $page->assertSeeIn('h1.count', '1');

    $page->press('@decrement');
    $page->assertSeeIn('h1.count', '0');
    $page->press('@decrement');
    $page->assertSeeIn('h1.count', '-1');
    $page->press('@increment');
    $page->assertSeeIn('h1.count', '0');
    $page->press('@increment');
    $page->press('@increment');
    $page->assertSeeIn('h1.count', '2');
});
