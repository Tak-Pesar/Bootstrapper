[Overview](../../README.md) / [Methods](../../methods.md) / [fragment](../../methods.md#fragment) / getCollectibleInfo

# fragment.getCollectibleInfo

Fetch information about a fragment collectible, see here for more info on the full flow

```tl
fragment.getCollectibleInfo#be1e85ba collectible:InputCollectible = fragment.CollectibleInfo;
```

* ID : `#be1e85ba`
* Schema : API , Layer 233
* Added : [Layer 177](../../layer/177/README.md)
* LiveProto TL : [tl.liveproto.dev/method/fragment.getCollectibleInfo/](https://tl.liveproto.dev/method/fragment.getCollectibleInfo/)
* Telegram docs : [core.telegram.org/method/fragment.getCollectibleInfo](https://core.telegram.org/method/fragment.getCollectibleInfo)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `collectible` | [`InputCollectible`](../../type/InputCollectible/README.md) | Required | Collectible to fetch info about |

## Result

[`fragment.CollectibleInfo`](../../type/fragment.CollectibleInfo/README.md)

Constructors that can be returned : [`fragment.collectibleInfo`](../../constructor/fragment.collectibleInfo/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `COLLECTIBLE_INVALID` | The specified collectible is invalid |
| 400 | `COLLECTIBLE_NOT_FOUND` | The specified collectible could not be found |

## Layer history

* [Layer 177](../../layer/177/README.md) : Added
