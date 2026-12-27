[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getExtendedMedia

# messages.getExtendedMedia

Fetch updated information about paid media, see here for the full flow

```tl
messages.getExtendedMedia#84f80814 peer:InputPeer id:Vector<int> = Updates;
```

* ID : `#84f80814`
* Schema : API , Layer 233
* Added : [Layer 146](../../layer/146/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getExtendedMedia/](https://tl.liveproto.dev/method/messages.getExtendedMedia/)
* Telegram docs : [core.telegram.org/method/messages.getExtendedMedia](https://core.telegram.org/method/messages.getExtendedMedia)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Peer with visible paid media messages |
| `id` | `Vector<int>` | Required | IDs of currently visible messages containing paid media |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Related

[`messages.sendMedia`](../../method/messages.sendMedia/README.md) , [`messages.uploadMedia`](../../method/messages.uploadMedia/README.md) , [`messages.searchSentMedia`](../../method/messages.searchSentMedia/README.md) , [`messages.sendMultiMedia`](../../method/messages.sendMultiMedia/README.md) , [`messages.uploadImportedMedia`](../../method/messages.uploadImportedMedia/README.md)

## Layer history

* [Layer 146](../../layer/146/README.md) : Added
