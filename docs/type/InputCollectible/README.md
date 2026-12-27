[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / InputCollectible

# InputCollectible

Represents a Fragment collectible

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/InputCollectible/](https://tl.liveproto.dev/type/InputCollectible/)
* Telegram docs : [core.telegram.org/type/InputCollectible](https://core.telegram.org/type/InputCollectible)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`inputCollectibleUsername`](../../constructor/inputCollectibleUsername/README.md) | `#e39460a9` | Represents a username fragment collectible |
| [`inputCollectiblePhone`](../../constructor/inputCollectiblePhone/README.md) | `#a2e214a4` | Represents a phone number fragment collectible |

## Signature

```tl
inputCollectibleUsername#e39460a9 username:string = InputCollectible;
inputCollectiblePhone#a2e214a4 phone:string = InputCollectible;
```

## Used by

### Accepted by 1

[`fragment.getCollectibleInfo`](../../method/fragment.getCollectibleInfo/README.md)

## Layer history

* [Layer 177](../../layer/177/README.md) : Added
