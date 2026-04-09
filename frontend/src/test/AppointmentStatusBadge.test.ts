import { mount } from "@vue/test-utils";
import { describe, it, expect } from "vitest";
import AppointmentStatusBadge from "../components/AppointmentStatusBadge.vue";

describe("AppointmentStatusBadge", () => {
  it("renders correct text for status", () => {
    const wrapper = mount(AppointmentStatusBadge, {
      props: { status: "completed", appointmentTime: "2026-04-08T14:30:00Z" },
    });
    expect(wrapper.text()).toContain("Completed");
  });

  it('adds "Soon" when scheduled within 15 minutes', () => {
    const soonTime = new Date(Date.now() + 10 * 60000).toISOString();
    const wrapper = mount(AppointmentStatusBadge, {
      props: { status: "scheduled", appointmentTime: soonTime },
    });
    expect(wrapper.text()).toContain("Soon");
  });

  it("emits click event with status", async () => {
    const wrapper = mount(AppointmentStatusBadge, {
      props: { status: "checked-in", appointmentTime: "2026-04-08T14:30:00Z" },
    });
    await wrapper.trigger("click");
    expect(wrapper.emitted("click")?.[0]).toEqual(["checked-in"]);
  });
});
