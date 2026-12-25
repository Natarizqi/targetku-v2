<x-action-buttons
    :editOnClick="'editRoutePermission(' . $routePermission->id . ')'"
    :deleteUrl="route('route-permission.destroy', $routePermission->id)"
    deleteTable="#table_route_permission" />
