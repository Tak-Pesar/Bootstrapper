[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / privacyValueAllowChatParticipants

# privacyValueAllowChatParticipants

Allow all participants of certain chats

```tl
privacyValueAllowChatParticipants#6b134e8e chats:Vector<long> = PrivacyRule;
```

* ID : `#6b134e8e`
* Schema : API , Layer 233
* Added : [Layer 100](../../layer/100/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/privacyValueAllowChatParticipants/](https://tl.liveproto.dev/constructor/privacyValueAllowChatParticipants/)
* Telegram docs : [core.telegram.org/constructor/privacyValueAllowChatParticipants](https://core.telegram.org/constructor/privacyValueAllowChatParticipants)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `chats` | `Vector<long>` | Required | Allowed chat IDs (either a chat or a supergroup ID, verbatim the way it is received in the constructor (i.e. unlike with bot API IDs, here group and supergroup IDs should be treated in the same way)) |

## Type

[`PrivacyRule`](../../type/PrivacyRule/README.md)

Other constructors of this type : [`privacyValueAllowContacts`](../../constructor/privacyValueAllowContacts/README.md) , [`privacyValueAllowAll`](../../constructor/privacyValueAllowAll/README.md) , [`privacyValueAllowUsers`](../../constructor/privacyValueAllowUsers/README.md) , [`privacyValueDisallowContacts`](../../constructor/privacyValueDisallowContacts/README.md) , [`privacyValueDisallowAll`](../../constructor/privacyValueDisallowAll/README.md) , [`privacyValueDisallowUsers`](../../constructor/privacyValueDisallowUsers/README.md) , [`privacyValueDisallowChatParticipants`](../../constructor/privacyValueDisallowChatParticipants/README.md) , [`privacyValueAllowCloseFriends`](../../constructor/privacyValueAllowCloseFriends/README.md) , [`privacyValueAllowPremium`](../../constructor/privacyValueAllowPremium/README.md) , [`privacyValueAllowBots`](../../constructor/privacyValueAllowBots/README.md) , [`privacyValueDisallowBots`](../../constructor/privacyValueDisallowBots/README.md)

## Related

[`inputPrivacyValueAllowChatParticipants`](../../constructor/inputPrivacyValueAllowChatParticipants/README.md) , [`privacyValueDisallowChatParticipants`](../../constructor/privacyValueDisallowChatParticipants/README.md) , [`inputPrivacyValueDisallowChatParticipants`](../../constructor/inputPrivacyValueDisallowChatParticipants/README.md) , [`privacyValueAllowAll`](../../constructor/privacyValueAllowAll/README.md) , [`privacyValueAllowBots`](../../constructor/privacyValueAllowBots/README.md) , [`privacyValueAllowContacts`](../../constructor/privacyValueAllowContacts/README.md) , [`privacyValueAllowPremium`](../../constructor/privacyValueAllowPremium/README.md) , [`privacyValueAllowUsers`](../../constructor/privacyValueAllowUsers/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 100](../../layer/100/README.md) : Added
