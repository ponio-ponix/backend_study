<?php

return [
    // /random/part → ランダムな部品1件
    'random/part' => [\Controllers\PartsController::class, 'showRandomPart'],
    // /parts?id=◯ → ID指定で1件
    'parts'       => [\Controllers\PartsController::class, 'showById'],
    
    'parts/search' => [\Controllers\PartsController::class, 'search'],
];
