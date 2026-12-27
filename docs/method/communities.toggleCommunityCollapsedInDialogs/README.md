[Overview](../../README.md) / [Methods](../../methods.md) / [communities](../../methods.md#communities) / toggleCommunityCollapsedInDialogs

# communities.toggleCommunityCollapsedInDialogs

```tl
communities.toggleCommunityCollapsedInDialogs#d766e3ea flags:# collapsed:flags.0?true community:InputChannel = Updates;
```

* ID : `#d766e3ea`
* Schema : API , Layer 233
* Added : [Layer 228](../../layer/228/README.md)
* LiveProto TL : [tl.liveproto.dev/method/communities.toggleCommunityCollapsedInDialogs/](https://tl.liveproto.dev/method/communities.toggleCommunityCollapsedInDialogs/)
* Telegram docs : [core.telegram.org/method/communities.toggleCommunityCollapsedInDialogs](https://core.telegram.org/method/communities.toggleCommunityCollapsedInDialogs)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `collapsed` | `true` | Flag `flags.0` |  |
| `community` | [`InputChannel`](../../type/InputChannel/README.md) | Required |  |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Layer history

* [Layer 228](../../layer/228/README.md) : Added
