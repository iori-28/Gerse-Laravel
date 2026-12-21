<?php

namespace App\Http\Requests;

// Same rules as creating; StoreGameRequest already ignores the current game in its unique rules.
class UpdateGameRequest extends StoreGameRequest {}
