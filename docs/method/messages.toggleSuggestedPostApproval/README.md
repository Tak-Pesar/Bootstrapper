[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / toggleSuggestedPostApproval

# messages.toggleSuggestedPostApproval

Approve or reject a suggested post

```tl
messages.toggleSuggestedPostApproval#8107455c flags:# reject:flags.1?true peer:InputPeer msg_id:int schedule_date:flags.0?int reject_comment:flags.2?string = Updates;
```

* ID : `#8107455c`
* Schema : API , Layer 233
* Added : [Layer 206](../../layer/206/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.toggleSuggestedPostApproval/](https://tl.liveproto.dev/method/messages.toggleSuggestedPostApproval/)
* Telegram docs : [core.telegram.org/method/messages.toggleSuggestedPostApproval](https://core.telegram.org/method/messages.toggleSuggestedPostApproval)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `reject` | `true` | Flag `flags.1` | Reject the suggested post |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Both for users and channels, must contain the ID of the direct messages monoforum (for channels, the topic ID is extracted automatically from the msg\_id) |
| `msg_id` | `int` | Required | ID of the suggestion message |
| `schedule_date` | `int` | Optional `flags.0` | Custom scheduling date |
| `reject_comment` | `string` | Optional `flags.2` | Optional comment for rejections (can only be used if reject is set) |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`messages.getSuggestedDialogFilters`](../../method/messages.getSuggestedDialogFilters/README.md)

## Layer history

* [Layer 206](../../layer/206/README.md) : Added
