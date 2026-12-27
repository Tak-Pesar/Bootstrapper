[Overview](../../README.md) / [Methods](../../methods.md) / [communities](../../methods.md#communities) / create

# communities.create

```tl
communities.create#a63859ec flags:# hidden:flags.1?true title:string about:flags.0?string peer:InputPeer = Updates;
```

* ID : `#a63859ec`
* Schema : API , Layer 233
* Added : [Layer 228](../../layer/228/README.md)
* LiveProto TL : [tl.liveproto.dev/method/communities.create/](https://tl.liveproto.dev/method/communities.create/)
* Telegram docs : [core.telegram.org/method/communities.create](https://core.telegram.org/method/communities.create)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `hidden` | `true` | Flag `flags.1` |  |
| `title` | `string` | Required |  |
| `about` | `string` | Optional `flags.0` |  |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required |  |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Layer history

* [Layer 228](../../layer/228/README.md) : Added
