package com.presidentuniversity.madfinal.data.model;

public class FacilityItem {
    public Integer id;
    public String key;
    public String name;
    public String slug;
    public String icon;
    /** available | unavailable | unknown (pivot status). */
    public String status;
    public String note;

    public boolean isAvailable() {
        return "available".equals(status);
    }

    public boolean isUnknown() {
        return status == null || "unknown".equals(status);
    }
}
