[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / setChatWallPaper

# messages.setChatWallPaper

Set a custom wallpaper in a specific private chat with another user

```tl
messages.setChatWallPaper#8ffacae1 flags:# for_both:flags.3?true revert:flags.4?true peer:InputPeer wallpaper:flags.0?InputWallPaper settings:flags.2?WallPaperSettings id:flags.1?int = Updates;
```

* ID : `#8ffacae1`
* Schema : API , Layer 233
* Added : [Layer 158](../../layer/158/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.setChatWallPaper/](https://tl.liveproto.dev/method/messages.setChatWallPaper/)
* Telegram docs : [core.telegram.org/method/messages.setChatWallPaper](https://core.telegram.org/method/messages.setChatWallPaper)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `for_both` | `true` | Flag `flags.3` | Only for Premium users, sets the specified wallpaper for both users of the chat, without requiring confirmation from the other user |
| `revert` | `true` | Flag `flags.4` | If we don't like the new wallpaper the other user of the chat has chosen for us using the for\_both flag, we can re-set our previous wallpaper just on our side using this flag |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The private chat where the wallpaper will be set |
| `wallpaper` | [`InputWallPaper`](../../type/InputWallPaper/README.md) | Optional `flags.0` | The wallpaper , obtained as described in the wallpaper documentation ; must not be provided when installing a wallpaper obtained from a [messageActionSetChatWallPaper](../../constructor/messageActionSetChatWallPaper/README.md) service message (id must be provided, instead) |
| `settings` | [`WallPaperSettings`](../../type/WallPaperSettings/README.md) | Optional `flags.2` | Wallpaper settings, obtained as described in the wallpaper documentation or from [messageActionSetChatWallPaper](../../constructor/messageActionSetChatWallPaper/README.md).wallpaper.settings |
| `id` | `int` | Optional `flags.1` | If the wallpaper was obtained from a [messageActionSetChatWallPaper](../../constructor/messageActionSetChatWallPaper/README.md) service message, must contain the ID of that message |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `WALLPAPER_INVALID` | The specified wallpaper is invalid |
| 400 | `WALLPAPER_NOT_FOUND` | The specified wallpaper could not be found |

## Related

[`messages.setChatTheme`](../../method/messages.setChatTheme/README.md) , [`messages.setChatAvailableReactions`](../../method/messages.setChatAvailableReactions/README.md) , [`messages.setBotGuestChatResult`](../../method/messages.setBotGuestChatResult/README.md) , [`messages.createChat`](../../method/messages.createChat/README.md) , [`messages.deleteChat`](../../method/messages.deleteChat/README.md) , [`messages.getChats`](../../method/messages.getChats/README.md) , [`messages.migrateChat`](../../method/messages.migrateChat/README.md) , [`messages.addChatUser`](../../method/messages.addChatUser/README.md)

## Layer history

* [Layer 167](../../layer/167/README.md) : Changed
* [Layer 158](../../layer/158/README.md) : Added
