[Overview](../../README.md) / [Methods](../../methods.md) / [channels](../../methods.md#channels) / toggleJoinRequest

# channels.toggleJoinRequest

Set whether all users should request admin approval to join the group

```tl
channels.toggleJoinRequest#ecc2618 flags:# apply_to_invites:flags.1?true channel:InputChannel enabled:Bool guard_bot:flags.0?InputUser = Updates;
```

* ID : `#0ecc2618`
* Schema : API , Layer 233
* Added : [Layer 142](../../layer/142/README.md)
* LiveProto TL : [tl.liveproto.dev/method/channels.toggleJoinRequest/](https://tl.liveproto.dev/method/channels.toggleJoinRequest/)
* Telegram docs : [core.telegram.org/method/channels.toggleJoinRequest](https://core.telegram.org/method/channels.toggleJoinRequest)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `apply_to_invites` | `true` | Flag `flags.1` |  |
| `channel` | [`InputChannel`](../../type/InputChannel/README.md) | Required | Group |
| `enabled` | [`Bool`](../../type/Bool/README.md) | Required | Toggle |
| `guard_bot` | [`InputUser`](../../type/InputUser/README.md) | Optional `flags.0` |  |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 400 | `CHAT_ID_INVALID` | The provided chat id is invalid |
| 400 | `CHAT_NOT_MODIFIED` | No changes were made to chat information because the new information you passed is identical to the current information |
| 400 | `CHAT_PUBLIC_REQUIRED` | You can only enable join requests in public groups |

## Layer history

* [Layer 226](../../layer/226/README.md) : Changed
* [Layer 142](../../layer/142/README.md) : Added
