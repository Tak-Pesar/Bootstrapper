[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / PrivacyRule

# PrivacyRule

Privacy rules together with privacy keys indicate what can or can't someone do and are specified by a PrivacyRule constructor, and its input counterpart [InputPrivacyRule](../../type/InputPrivacyRule/README.md)

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/PrivacyRule/](https://tl.liveproto.dev/type/PrivacyRule/)
* Telegram docs : [core.telegram.org/type/PrivacyRule](https://core.telegram.org/type/PrivacyRule)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`privacyValueAllowContacts`](../../constructor/privacyValueAllowContacts/README.md) | `#fffe1bac` | Allow all contacts |
| [`privacyValueAllowAll`](../../constructor/privacyValueAllowAll/README.md) | `#65427b82` | Allow all users |
| [`privacyValueAllowUsers`](../../constructor/privacyValueAllowUsers/README.md) | `#b8905fb2` | Allow only certain users |
| [`privacyValueDisallowContacts`](../../constructor/privacyValueDisallowContacts/README.md) | `#f888fa1a` | Disallow only contacts |
| [`privacyValueDisallowAll`](../../constructor/privacyValueDisallowAll/README.md) | `#8b73e763` | Disallow all users |
| [`privacyValueDisallowUsers`](../../constructor/privacyValueDisallowUsers/README.md) | `#e4621141` | Disallow only certain users |
| [`privacyValueAllowChatParticipants`](../../constructor/privacyValueAllowChatParticipants/README.md) | `#6b134e8e` | Allow all participants of certain chats |
| [`privacyValueDisallowChatParticipants`](../../constructor/privacyValueDisallowChatParticipants/README.md) | `#41c87565` | Disallow only participants of certain chats |
| [`privacyValueAllowCloseFriends`](../../constructor/privacyValueAllowCloseFriends/README.md) | `#f7e8d89b` | Allow only close friends |
| [`privacyValueAllowPremium`](../../constructor/privacyValueAllowPremium/README.md) | `#ece9814b` | Allow only users with a Premium subscription , currently only usable for inputPrivacyKeyChatInvite |
| [`privacyValueAllowBots`](../../constructor/privacyValueAllowBots/README.md) | `#21461b5d` | Allow bots and mini apps |
| [`privacyValueDisallowBots`](../../constructor/privacyValueDisallowBots/README.md) | `#f6a5f82f` | Disallow bots and mini apps |

## Signature

```tl
privacyValueAllowContacts#fffe1bac = PrivacyRule;
privacyValueAllowAll#65427b82 = PrivacyRule;
privacyValueAllowUsers#b8905fb2 users:Vector<long> = PrivacyRule;
privacyValueDisallowContacts#f888fa1a = PrivacyRule;
privacyValueDisallowAll#8b73e763 = PrivacyRule;
privacyValueDisallowUsers#e4621141 users:Vector<long> = PrivacyRule;
privacyValueAllowChatParticipants#6b134e8e chats:Vector<long> = PrivacyRule;
privacyValueDisallowChatParticipants#41c87565 chats:Vector<long> = PrivacyRule;
privacyValueAllowCloseFriends#f7e8d89b = PrivacyRule;
privacyValueAllowPremium#ece9814b = PrivacyRule;
privacyValueAllowBots#21461b5d = PrivacyRule;
privacyValueDisallowBots#f6a5f82f = PrivacyRule;
```

## Used by

### Contained in 3

[`account.privacyRules`](../../constructor/account.privacyRules/README.md) , [`storyItem`](../../constructor/storyItem/README.md) , [`updatePrivacy`](../../constructor/updatePrivacy/README.md)

## Layer history

* [Layer 19](../../layer/19/README.md) : Added
