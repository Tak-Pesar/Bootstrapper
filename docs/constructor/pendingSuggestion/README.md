[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / pendingSuggestion

# pendingSuggestion

Represents a custom pending suggestion

```tl
pendingSuggestion#e7e82e12 suggestion:string title:TextWithEntities description:TextWithEntities url:string = PendingSuggestion;
```

* ID : `#e7e82e12`
* Schema : API , Layer 233
* Added : [Layer 203](../../layer/203/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/pendingSuggestion/](https://tl.liveproto.dev/constructor/pendingSuggestion/)
* Telegram docs : [core.telegram.org/constructor/pendingSuggestion](https://core.telegram.org/constructor/pendingSuggestion)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `suggestion` | `string` | Required | The suggestion ID, can be passed to [help.dismissSuggestion](../../method/help.dismissSuggestion/README.md) |
| `title` | [`TextWithEntities`](../../type/TextWithEntities/README.md) | Required | Title of the suggestion |
| `description` | [`TextWithEntities`](../../type/TextWithEntities/README.md) | Required | Body of the suggestion |
| `url` | `string` | Required | URL to open when the user clicks on the suggestion |

## Type

[`PendingSuggestion`](../../type/PendingSuggestion/README.md)

## Related

[`webPagePending`](../../constructor/webPagePending/README.md) , [`updatePendingJoinRequests`](../../constructor/updatePendingJoinRequests/README.md) , [`messageActionNewCreatorPending`](../../constructor/messageActionNewCreatorPending/README.md) , [`updateWalletTonConnectPendingDisconnect`](../../constructor/updateWalletTonConnectPendingDisconnect/README.md)

## Layer history

* [Layer 203](../../layer/203/README.md) : Added
