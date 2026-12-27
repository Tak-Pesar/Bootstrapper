[Overview](../../README.md) / [Methods](../../methods.md) / [channels](../../methods.md#channels) / toggleViewForumAsMessages

# channels.toggleViewForumAsMessages

Users may also choose to display messages from all topics of a forum as if they were sent to a normal group, using a "View as messages" setting in the local client: this setting only affects the current account, and is synced to other logged in sessions using this method

```tl
channels.toggleViewForumAsMessages#9738bb15 channel:InputChannel enabled:Bool = Updates;
```

* ID : `#9738bb15`
* Schema : API , Layer 233
* Added : [Layer 167](../../layer/167/README.md)
* LiveProto TL : [tl.liveproto.dev/method/channels.toggleViewForumAsMessages/](https://tl.liveproto.dev/method/channels.toggleViewForumAsMessages/)
* Telegram docs : [core.telegram.org/method/channels.toggleViewForumAsMessages](https://core.telegram.org/method/channels.toggleViewForumAsMessages)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `channel` | [`InputChannel`](../../type/InputChannel/README.md) | Required | The forum |
| `enabled` | [`Bool`](../../type/Bool/README.md) | Required | The new value of the view\_forum\_as\_messages flag |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |

## Related

[`channels.toggleForum`](../../method/channels.toggleForum/README.md) , [`channels.deleteMessages`](../../method/channels.deleteMessages/README.md) , [`channels.getMessages`](../../method/channels.getMessages/README.md) , [`channels.exportMessageLink`](../../method/channels.exportMessageLink/README.md) , [`channels.getMessageAuthor`](../../method/channels.getMessageAuthor/README.md) , [`channels.getSendAs`](../../method/channels.getSendAs/README.md) , [`channels.readMessageContents`](../../method/channels.readMessageContents/README.md) , [`channels.restrictSponsoredMessages`](../../method/channels.restrictSponsoredMessages/README.md)

## Layer history

* [Layer 167](../../layer/167/README.md) : Added
