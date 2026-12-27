[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / sendScreenshotNotification

# messages.sendScreenshotNotification

Notify the other user in a private chat that a screenshot of the chat was taken

```tl
messages.sendScreenshotNotification#a1405817 peer:InputPeer reply_to:InputReplyTo random_id:long = Updates;
```

* ID : `#a1405817`
* Schema : API , Layer 233
* Added : [Layer 70](../../layer/70/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.sendScreenshotNotification/](https://tl.liveproto.dev/method/messages.sendScreenshotNotification/)
* Telegram docs : [core.telegram.org/method/messages.sendScreenshotNotification](https://core.telegram.org/method/messages.sendScreenshotNotification)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Other user |
| `reply_to` | [`InputReplyTo`](../../type/InputReplyTo/README.md) | Required | Indicates the message that was screenshotted (the specified message ID can also be 0 to avoid indicating any specific message) |
| `random_id` | `long` | Required | Random ID to avoid message resending. See here for more info on random ID deduplication and [updateMessageID](../../constructor/updateMessageID/README.md) mapping |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `INPUT_USER_DEACTIVATED` | The specified user was deleted |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `REPLY_MESSAGE_ID_INVALID` | The specified reply-to message ID is invalid |
| 400 | `STORY_ID_INVALID` | The specified story ID is invalid |
| 400 | `YOU_BLOCKED_USER` | You blocked this user |

## Layer history

* [Layer 160](../../layer/160/README.md) : Changed
* [Layer 70](../../layer/70/README.md) : Added
