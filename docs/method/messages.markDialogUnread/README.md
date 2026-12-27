[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / markDialogUnread

# messages.markDialogUnread

Manually mark dialog as unread

```tl
messages.markDialogUnread#8c5006f8 flags:# unread:flags.0?true parent_peer:flags.1?InputPeer peer:InputDialogPeer = Bool;
```

* ID : `#8c5006f8`
* Schema : API , Layer 233
* Added : [Layer 82](../../layer/82/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.markDialogUnread/](https://tl.liveproto.dev/method/messages.markDialogUnread/)
* Telegram docs : [core.telegram.org/method/messages.markDialogUnread](https://core.telegram.org/method/messages.markDialogUnread)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `unread` | `true` | Flag `flags.0` | Mark as unread/read |
| `parent_peer` | [`InputPeer`](../../type/InputPeer/README.md) | Optional `flags.1` | If set, must be equal to the ID of a monoforum, and will affect the monoforum topic passed in peer |
| `peer` | [`InputDialogPeer`](../../type/InputDialogPeer/README.md) | Required | Dialog |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`messages.getDialogUnreadMarks`](../../method/messages.getDialogUnreadMarks/README.md) , [`messages.getDialogs`](../../method/messages.getDialogs/README.md) , [`messages.getDialogFilters`](../../method/messages.getDialogFilters/README.md) , [`messages.getPeerDialogs`](../../method/messages.getPeerDialogs/README.md) , [`messages.getPinnedDialogs`](../../method/messages.getPinnedDialogs/README.md) , [`messages.getSavedDialogs`](../../method/messages.getSavedDialogs/README.md) , [`messages.getUnreadMentions`](../../method/messages.getUnreadMentions/README.md) , [`messages.getUnreadReactions`](../../method/messages.getUnreadReactions/README.md)

## Layer history

* [Layer 204](../../layer/204/README.md) : Changed
* [Layer 82](../../layer/82/README.md) : Added
