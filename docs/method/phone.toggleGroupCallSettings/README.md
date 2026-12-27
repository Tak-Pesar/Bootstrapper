[Overview](../../README.md) / [Methods](../../methods.md) / [phone](../../methods.md#phone) / toggleGroupCallSettings

# phone.toggleGroupCallSettings

Change group call settings. Each setting supports different group call types, see here for more info

```tl
phone.toggleGroupCallSettings#974392f2 flags:# reset_invite_hash:flags.1?true call:InputGroupCall join_muted:flags.0?Bool messages_enabled:flags.2?Bool send_paid_messages_stars:flags.3?long = Updates;
```

* ID : `#974392f2`
* Schema : API , Layer 233
* Added : [Layer 122](../../layer/122/README.md)
* LiveProto TL : [tl.liveproto.dev/method/phone.toggleGroupCallSettings/](https://tl.liveproto.dev/method/phone.toggleGroupCallSettings/)
* Telegram docs : [core.telegram.org/method/phone.toggleGroupCallSettings](https://core.telegram.org/method/phone.toggleGroupCallSettings)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `reset_invite_hash` | `true` | Flag `flags.1` | Invalidate existing invite links for video chats, livestreams and conferences |
| `call` | [`InputGroupCall`](../../type/InputGroupCall/README.md) | Required | Group call whose settings should be changed |
| `join_muted` | [`Bool`](../../type/Bool/README.md) | Optional `flags.0` | Whether users joining a non-RTMP video chat/livestream should be muted by default |
| `messages_enabled` | [`Bool`](../../type/Bool/README.md) | Optional `flags.2` | Enable or disable the in-call message overlay in video chats/livestreams, conferences and live stories, including in RTMP mode |
| `send_paid_messages_stars` | `long` | Optional `flags.3` | Set the minimum Telegram Stars donation required from users other than the live story owner for each comment; the owner may always comment without donating, and 0 allows free comments for everyone |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 403 | `GROUPCALL_CHANGE_FORBIDDEN` | You cannot change this group call setting |
| 403 | `GROUPCALL_FORBIDDEN` | The specified group call cannot be used in this context |
| 400 | `GROUPCALL_INVALID` | The specified group call is invalid |
| 400 | `GROUPCALL_NOT_MODIFIED` | Group call settings weren't modified |

## Related

[`phone.toggleGroupCallRecord`](../../method/phone.toggleGroupCallRecord/README.md) , [`phone.toggleGroupCallStartSubscription`](../../method/phone.toggleGroupCallStartSubscription/README.md) , [`phone.checkGroupCall`](../../method/phone.checkGroupCall/README.md) , [`phone.createGroupCall`](../../method/phone.createGroupCall/README.md) , [`phone.discardGroupCall`](../../method/phone.discardGroupCall/README.md) , [`phone.getGroupCall`](../../method/phone.getGroupCall/README.md) , [`phone.joinGroupCall`](../../method/phone.joinGroupCall/README.md) , [`phone.leaveGroupCall`](../../method/phone.leaveGroupCall/README.md)

## Layer history

* [Layer 217](../../layer/217/README.md) : Changed
* [Layer 216](../../layer/216/README.md) : Changed
* [Layer 125](../../layer/125/README.md) : Changed
* [Layer 122](../../layer/122/README.md) : Added
