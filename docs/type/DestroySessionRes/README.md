[Overview](../../README.md) / [Types](../../types.md) / [mtproto](../../types.md#mtproto) / DestroySessionRes

# DestroySessionRes

* Schema : MTProto
* LiveProto TL : [tl.liveproto.dev/type/DestroySessionRes/](https://tl.liveproto.dev/type/DestroySessionRes/)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`destroy_session_ok`](../../constructor/destroy_session_ok/README.md) | `#e22045fc` |  |
| [`destroy_session_none`](../../constructor/destroy_session_none/README.md) | `#62d350c9` |  |

## Signature

```tl
destroy_session_ok#e22045fc session_id:long = DestroySessionRes;
destroy_session_none#62d350c9 session_id:long = DestroySessionRes;
```

## Used by

### Returned by 1

[`destroy_session`](../../method/destroy_session/README.md)

## Layer history

* [Layer 195](../../layer/195/README.md) : Added
* [Layer 194](../../layer/194/README.md) : Removed
* [Layer 158](../../layer/158/README.md) : Added
* [Layer 156](../../layer/156/README.md) : Removed
* [Layer 148](../../layer/148/README.md) : Added
* [Layer 147](../../layer/147/README.md) : Removed
* [Layer 14](../../layer/14/README.md) : Added
