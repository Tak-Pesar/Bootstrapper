[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / setDefaultReaction

# messages.setDefaultReaction

Change default emoji reaction to use in the quick reaction menu: the value is synced across devices and can be fetched using [help.getConfig](../../method/help.getConfig/README.md), reactions\_default field

```tl
messages.setDefaultReaction#4f47a016 reaction:Reaction = Bool;
```

* ID : `#4f47a016`
* Schema : API , Layer 233
* Added : [Layer 136](../../layer/136/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.setDefaultReaction/](https://tl.liveproto.dev/method/messages.setDefaultReaction/)
* Telegram docs : [core.telegram.org/method/messages.setDefaultReaction](https://core.telegram.org/method/messages.setDefaultReaction)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `reaction` | [`Reaction`](../../type/Reaction/README.md) | Required | New emoji reaction |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `REACTION_INVALID` | The specified reaction is invalid |

## Related

[`messages.getDefaultTagReactions`](../../method/messages.getDefaultTagReactions/README.md) , [`messages.setChatAvailableReactions`](../../method/messages.setChatAvailableReactions/README.md) , [`messages.setDefaultHistoryTTL`](../../method/messages.setDefaultHistoryTTL/README.md) , [`messages.readReactions`](../../method/messages.readReactions/README.md) , [`messages.reportReaction`](../../method/messages.reportReaction/README.md) , [`messages.sendReaction`](../../method/messages.sendReaction/README.md) , [`messages.clearRecentReactions`](../../method/messages.clearRecentReactions/README.md) , [`messages.deleteParticipantReaction`](../../method/messages.deleteParticipantReaction/README.md)

## Layer history

* [Layer 145](../../layer/145/README.md) : Changed
* [Layer 136](../../layer/136/README.md) : Added
