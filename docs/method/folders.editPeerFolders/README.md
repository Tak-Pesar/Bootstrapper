[Overview](../../README.md) / [Methods](../../methods.md) / [folders](../../methods.md#folders) / editPeerFolders

# folders.editPeerFolders

Edit peers in peer folder

```tl
folders.editPeerFolders#6847d0ab folder_peers:Vector<InputFolderPeer> = Updates;
```

* ID : `#6847d0ab`
* Schema : API , Layer 233
* Added : [Layer 99](../../layer/99/README.md)
* LiveProto TL : [tl.liveproto.dev/method/folders.editPeerFolders/](https://tl.liveproto.dev/method/folders.editPeerFolders/)
* Telegram docs : [core.telegram.org/method/folders.editPeerFolders](https://core.telegram.org/method/folders.editPeerFolders)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `folder_peers` | `Vector<`[`InputFolderPeer`](../../type/InputFolderPeer/README.md)`>` | Required | New peer list |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `CHAT_ID_INVALID` | The provided chat id is invalid |
| 400 | `FOLDER_ID_INVALID` | Invalid folder ID |

## Layer history

* [Layer 99](../../layer/99/README.md) : Added
