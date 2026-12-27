[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / editChatParticipantRank

# messages.editChatParticipantRank

Edit a group participant's tag

```tl
messages.editChatParticipantRank#a00f32b0 peer:InputPeer participant:InputPeer rank:string = Updates;
```

* ID : `#a00f32b0`
* Schema : API , Layer 233
* Added : [Layer 223](../../layer/223/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.editChatParticipantRank/](https://tl.liveproto.dev/method/messages.editChatParticipantRank/)
* Telegram docs : [core.telegram.org/method/messages.editChatParticipantRank](https://core.telegram.org/method/messages.editChatParticipantRank)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The basic group/supergroup |
| `participant` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The participant |
| `rank` | `string` | Required | The new tag |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`messages.editChatAbout`](../../method/messages.editChatAbout/README.md) , [`messages.editChatAdmin`](../../method/messages.editChatAdmin/README.md) , [`messages.editChatCreator`](../../method/messages.editChatCreator/README.md) , [`messages.editChatPhoto`](../../method/messages.editChatPhoto/README.md) , [`messages.editChatTitle`](../../method/messages.editChatTitle/README.md) , [`messages.editExportedChatInvite`](../../method/messages.editExportedChatInvite/README.md) , [`messages.editChatDefaultBannedRights`](../../method/messages.editChatDefaultBannedRights/README.md) , [`messages.createChat`](../../method/messages.createChat/README.md)

## Layer history

* [Layer 223](../../layer/223/README.md) : Added
