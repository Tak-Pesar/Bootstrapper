[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / setChatTheme

# messages.setChatTheme

Change the chat theme of a certain chat, see here for more info

```tl
messages.setChatTheme#81202c9 peer:InputPeer theme:InputChatTheme = Updates;
```

* ID : `#081202c9`
* Schema : API , Layer 233
* Added : [Layer 132](../../layer/132/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.setChatTheme/](https://tl.liveproto.dev/method/messages.setChatTheme/)
* Telegram docs : [core.telegram.org/method/messages.setChatTheme](https://core.telegram.org/method/messages.setChatTheme)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Private chat where to change theme |
| `theme` | [`InputChatTheme`](../../type/InputChatTheme/README.md) | Required | The theme to set |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `EMOJI_INVALID` | The specified theme emoji is valid |
| 400 | `EMOJI_NOT_MODIFIED` | The theme wasn't changed |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`messages.setShareTheme`](../../method/messages.setShareTheme/README.md) , [`messages.setChatAvailableReactions`](../../method/messages.setChatAvailableReactions/README.md) , [`messages.setChatWallPaper`](../../method/messages.setChatWallPaper/README.md) , [`messages.setBotGuestChatResult`](../../method/messages.setBotGuestChatResult/README.md) , [`messages.createChat`](../../method/messages.createChat/README.md) , [`messages.deleteChat`](../../method/messages.deleteChat/README.md) , [`messages.getChats`](../../method/messages.getChats/README.md) , [`messages.migrateChat`](../../method/messages.migrateChat/README.md)

## Layer history

* [Layer 214](../../layer/214/README.md) : Changed
* [Layer 132](../../layer/132/README.md) : Added
