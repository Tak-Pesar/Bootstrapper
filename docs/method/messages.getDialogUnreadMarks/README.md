[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getDialogUnreadMarks

# messages.getDialogUnreadMarks

Get dialogs manually marked as unread

```tl
messages.getDialogUnreadMarks#21202222 flags:# parent_peer:flags.0?InputPeer = Vector<DialogPeer>;
```

* ID : `#21202222`
* Schema : API , Layer 233
* Added : [Layer 82](../../layer/82/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getDialogUnreadMarks/](https://tl.liveproto.dev/method/messages.getDialogUnreadMarks/)
* Telegram docs : [core.telegram.org/method/messages.getDialogUnreadMarks](https://core.telegram.org/method/messages.getDialogUnreadMarks)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `parent_peer` | [`InputPeer`](../../type/InputPeer/README.md) | Optional `flags.0` | Can be equal to the ID of a monoforum, to fetch monoforum topics manually marked as unread |

## Result

`Vector<`[`DialogPeer`](../../type/DialogPeer/README.md)`>`

Constructors that can be returned : [`dialogPeer`](../../constructor/dialogPeer/README.md) , [`dialogPeerFolder`](../../constructor/dialogPeerFolder/README.md) , [`dialogPeerCommunity`](../../constructor/dialogPeerCommunity/README.md)

## Related

[`messages.markDialogUnread`](../../method/messages.markDialogUnread/README.md) , [`messages.getDialogs`](../../method/messages.getDialogs/README.md) , [`messages.getDialogFilters`](../../method/messages.getDialogFilters/README.md) , [`messages.getPeerDialogs`](../../method/messages.getPeerDialogs/README.md) , [`messages.getPinnedDialogs`](../../method/messages.getPinnedDialogs/README.md) , [`messages.getSavedDialogs`](../../method/messages.getSavedDialogs/README.md) , [`messages.getUnreadMentions`](../../method/messages.getUnreadMentions/README.md) , [`messages.getUnreadReactions`](../../method/messages.getUnreadReactions/README.md)

## Layer history

* [Layer 204](../../layer/204/README.md) : Changed
* [Layer 82](../../layer/82/README.md) : Added
