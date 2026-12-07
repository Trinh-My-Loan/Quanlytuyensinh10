<?php
function actor_default_period($periods,$assigned){foreach($periods as $p)if(isset($assigned[$p['id']]))return (string)$p['id'];return $periods?(string)$periods[0]['id']:'';}
