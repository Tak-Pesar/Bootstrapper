[Overview](../../README.md) / [Types](../../types.md) / [updates](../../types.md#updates) / State

# updates.State

Object contains info on state for further updates

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/updates.State/](https://tl.liveproto.dev/type/updates.State/)
* Telegram docs : [core.telegram.org/type/updates.State](https://core.telegram.org/type/updates.State)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`updates.state`](../../constructor/updates.state/README.md) | `#a56c2a3e` | Updates state |

## Signature

```tl
updates.state#a56c2a3e pts:int qts:int date:int seq:int unread_count:int = updates.State;
```

## Used by

### Returned by 1

[`updates.getState`](../../method/updates.getState/README.md)

### Contained in 3

[`messages.peerDialogs`](../../constructor/messages.peerDialogs/README.md) , [`updates.difference`](../../constructor/updates.difference/README.md) , [`updates.differenceSlice`](../../constructor/updates.differenceSlice/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
