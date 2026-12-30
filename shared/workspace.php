<?php
declare(strict_types=1);

function workspace(?array $me): array
{
    $role=$me['role']??'';
    $id=$me['id']??0;
    $base=['me'=>$me,'zones'=>zones($role==='Administrator')];
    return $base + match($role)
    {
        'Administrator'=>['users'=>m1Users(),'riders'=>m1Riders(false)]+m3Hubs()+m5Reports(),
        'Hub Operator'=>['riders'=>m1Riders(true)] +m3Hubs()+m2HubParcels()+m3Scans(),
        'Customer'=>m2Shipments($id)+m5Notes($id),
        'Riders'=>m4Stops($id),
        default=>[],
    };
}