[Overview](../../README.md) / [Methods](../../methods.md) / [channels](../../methods.md#channels) / toggleForum

# channels.toggleForum

Enable or disable forum functionality in a supergroup

```tl
channels.toggleForum#a2952b54 channel:InputChannel enabled:Bool tabs:Bool sidebar:Bool = Updates;
```

* ID : `#a2952b54`
* Schema : API , Layer 233
* Added : [Layer 148](../../layer/148/README.md)
* LiveProto TL : [tl.liveproto.dev/method/channels.toggleForum/](https://tl.liveproto.dev/method/channels.toggleForum/)
* Telegram docs : [core.telegram.org/method/channels.toggleForum](https://core.telegram.org/method/channels.toggleForum)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `channel` | [`InputChannel`](../../type/InputChannel/README.md) | Required | Supergroup ID |
| `enabled` | [`Bool`](../../type/Bool/README.md) | Required | Enable or disable forum functionality |
| `tabs` | [`Bool`](../../type/Bool/README.md) | Required | If true enables the tabbed forum UI, otherwise enables the list-based forum UI |
| `sidebar` | [`Bool`](../../type/Bool/README.md) | Required |  |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 400 | `CHAT_DISCUSSION_UNALLOWED` | You can't enable forum topics in a discussion group linked to a channel |
| 400 | `CHAT_ID_INVALID` | The provided chat id is invalid |
| 400 | `CHAT_NOT_MODIFIED` | No changes were made to chat information because the new information you passed is identical to the current information |

## Related

[`channels.toggleViewForumAsMessages`](../../method/channels.toggleViewForumAsMessages/README.md)

## Layer history

* [Layer 233](../../layer/233/README.md) : Changed
* [Layer 204](../../layer/204/README.md) : Changed
* [Layer 148](../../layer/148/README.md) : Added
